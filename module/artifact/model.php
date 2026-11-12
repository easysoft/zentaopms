<?php
declare(strict_types=1);

/**
 * The model file of artifact module of ZenTaoPMS.
 *
 * @copyright   Copyright 2009-2025 禅道软件（青岛）有限公司(ZenTao Software (Qingdao) Co., Ltd. www.zentao.net)
 * @license     ZPL(https://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      Yang Li <liyang@chandao.com>
 * @package     artifact
 * @link        https://www.zentao.net
 */
class artifactModel extends model
{
    /**
     * 获取流水线列表。
     * Get pipeline list.
     *
     * @param  int $spaceID
     * @param  int $repoID
     * @param  string $scope
     * @param  ?object $pager
     * @access public
     * @return array
     */
    public function getLibList(int $spaceID = 0, int $repoID = 0, string $scope = 'space', string $orderBy = 'id_desc', ?object $pager = null): array
    {
        $space = $this->loadModel('space')->getByID($spaceID);
        if(!empty($space) && $space->acl != 'open' && !$this->app->user->admin)
        {
            if(empty($space->members) || !isset($space->members[$this->app->user->account])) return array();
        }

        $privCondition = '';
        if(!$this->app->user->admin)
        {
            $spaceIdList = array_keys($this->loadModel('space')->getPairs());
            $repoIdList  = array_keys($this->loadModel('repo')->getRepoPairs());

            $spaceIds = empty($spaceIdList) ? '0' : implode(',', $spaceIdList);
            $repoIds  = empty($repoIdList) ? '0' : implode(',', $repoIdList);
            $privCondition = "((`repoID` = 0 AND `spaceID` IN ({$spaceIds})) OR (`repoID` != 0 AND `repoID` IN ({$repoIds})))";
        }

        return $this->dao->select('*')->from(TABLE_ARTIFACT)
            ->where('deleted')->eq(0)
            ->beginIF($scope != 'all')->andWhere('scope')->eq($scope)->fi()
            ->beginIF($this->app->tab != 'artifact' || $spaceID != 0)->andWhere('`spaceID`')->eq($spaceID)->fi()
            ->beginIF($repoID && $scope != 'all')->andWhere('`repoID`')->eq($repoID)->fi()
            ->beginIF(!empty($privCondition))->andWhere($privCondition)->fi()
            ->orderBy($orderBy)
            ->page($pager)
            ->fetchAll('id');
    }

    /**
     * 获取制品库键值对。
     * Get artifact repo pairs.
     *
     * @param  string $scope
     * @param  string $type
     * @param  string $account
     * @access public
     * @return array
     */
    public function getLibPairs(string $scope = '', string $type = '', array $spaceIdList = array(), array $repoIdList = array()): array
    {
        return $this->dao->select('id, name')->from(TABLE_ARTIFACT)
            ->where('deleted')->eq(0)
            ->beginIF($scope && $scope != 'all')->andWhere('scope')->eq($scope)->fi()
            ->beginIF(!empty($spaceIdList))->andWhere('`spaceID`')->in($spaceIdList)->fi()
            ->beginIF(!empty($repoIdList))->andWhere('`repoID`')->in($repoIdList)->fi()
            ->beginIF($type)->andWhere('type')->eq($type)->fi()
            ->fetchPairs('id');
    }

    /**
     * 获取制品库节点。
     * Get artifact nodes.
     *
     * @param  object $artifactLib
     * @param  string $path
     * @access public
     * @return array
     */
    public function getArtifactLibNodes(object $artifactLib, string $path): array
    {
        $nodes = array();
        if(empty($artifactLib->id)) return $nodes;

        $param = array();
        $param['artifactID'] = $artifactLib->id;
        $param['format']     = $artifactLib->type;
        $param['level']      = 'asset';
        $param['path']       = $path;
        $param['type']       = $artifactLib->scope;
        $param['spaceID']    = $artifactLib->spaceID;
        $param['repoID']     = $artifactLib->repoID;

        $nodes = $this->loadModel('gitfox')->request('/artifacts/nodes', 'POST', $param);
        if(dao::isError()) return array();

        return $nodes;
    }

    /**
     * 上传制品.
     * Upload artifact.
     *
     * @param  int $artifactID
     * @param  array $file
     * @param  string $path
     * @access public
     * @return bool|array|object
     */
    public function uploadArtifact(int $artifactLibID, array $file, string $path = '', string $overwrite = ''): bool|array|object
    {
        $artifactLib = $this->fetchByID($artifactLibID);
        if(empty($artifactLib)) return false;

        $param = array();
        $param['artifactID'] = $artifactLibID;
        $name                = str_replace('\\', '/', $file['name']);
        $param['name']       = substr($name, strrpos('/' . $name, '/'));
        $param['group']      = ltrim($path, '/');
        $param['file']       = curl_file_create($file['tmp_name']);
        if($overwrite) $param['overwrite'] = $overwrite;

        $apiRoot = $this->loadModel('gitfox')->getApiRoot();
        $result  = json_decode(common::http(sprintf($apiRoot->url, "/artifacts/upload/{$artifactLib->type}"), $param, array(), $apiRoot->header, 'data', 'POST', 3000));
        return $this->gitfox->getResponse($result);
    }

    /**
     * 获取目录内下一个可用的制品文件名。
     * Get the next available artifact file name in a directory.
     *
     * @param  int    $artifactLibID
     * @param  string $path
     * @param  string $name
     * @access public
     * @return string
     */
    public function getNextArtifactName(int $artifactLibID, string $path, string $name): string
    {
        $artifactLib = $this->fetchByID($artifactLibID);
        if(empty($artifactLib)) return '';

        $groups = $this->dao->select('id,parentID,name')->from(TABLE_ARTIFACTGROUPS)
            ->where('artifactLibID')->eq($artifactLibID)
            ->andWhere('type')->eq($artifactLib->type)
            ->andWhere('deleted')->eq(0)
            ->fetchAll();

        $groupChildren = array();
        foreach($groups as $group)
        {
            $parentID = (int)$group->parentID;
            if(!isset($groupChildren[$parentID])) $groupChildren[$parentID] = array();
            $groupChildren[$parentID][$group->name] = (int)$group->id;
        }

        $groupID  = 0;
        $pathList = array_values(array_filter(explode('/', trim($path, '/')), function($part) { return $part !== ''; }));
        foreach($pathList as $groupName)
        {
            if(!isset($groupChildren[$groupID][$groupName])) return '';
            $groupID = $groupChildren[$groupID][$groupName];
        }

        $existingAssets = $this->dao->select('basename')->from(TABLE_ARTIFACTASSET)
            ->where('artifactLibID')->eq($artifactLibID)
            ->andWhere('groupID')->eq($groupID)
            ->andWhere('deleted')->eq(0)
            ->fetchAll();

        $usedNames = array();
        foreach($existingAssets as $asset) $usedNames[strtolower((string)$asset->basename)] = true;

        $name = basename(str_replace('\\', '/', $name));
        list($stem, $extension) = $this->splitArtifactFileName($name);
        for($index = 1; $index <= 1000; $index++)
        {
            $candidate = $stem . '(' . $index . ')' . $extension;
            if(!isset($usedNames[strtolower($candidate)])) return $candidate;
        }

        return '';
    }

    /**
     * 拆分文件名和扩展名，保留常见的复合扩展名。
     * Split a file name and extension while preserving common compound extensions.
     *
     * @param  string $name
     * @access protected
     * @return array
     */
    protected function splitArtifactFileName(string $name): array
    {
        $compoundExtensions = array('.tar.gz', '.tar.bz2', '.tar.xz', '.tar.zst', '.min.js', '.min.css', '.spec.ts', '.test.ts', '.d.ts');
        $leadingDots        = 0;
        while($leadingDots < strlen($name) && $name[$leadingDots] === '.') $leadingDots++;
        $scanName = substr($name, $leadingDots);

        foreach($compoundExtensions as $extension)
        {
            if(strlen($scanName) > strlen($extension) && substr_compare(strtolower($scanName), $extension, -strlen($extension)) === 0)
            {
                $cutPosition = strlen($name) - strlen($extension);
                return array(substr($name, 0, $cutPosition), substr($name, $cutPosition));
            }
        }

        $dotPosition = strrpos($name, '.');
        if($dotPosition === false || $dotPosition === 0) return array($name, '');
        return array(substr($name, 0, $dotPosition), substr($name, $dotPosition));
    }

    /**
     * 获取制品列表。
     * Get artifact list.
     *
     * @param  string  $entityID
     * @param  int     $artifactLibID
     * @param  string  $orderBy
     * @param  ?object $pager
     * @access public
     * @return array
     */
    public function getAssetListByNodeID(string $entityID, int $artifactLibID = 0, string $orderBy = 'editedDate_desc', ?object $pager = null): array
    {
        if(!$entityID) return array();
        list($sort, $order) = explode('_', $orderBy);

        $params = array();
        $params['artifactID'] = (int)$artifactLibID;
        $params['entityID']   = $entityID;
        $params['page']       = is_null($pager) ? 1 : $pager->pageID;
        $params['pageSize']   = is_null($pager) ? 20 : $pager->recPerPage;
        $params['sort']       = $sort;
        $params['order']      = $order;
        $params['more']       = true;

        if(strpos($entityID, 'asset.') === 0)
        {
            $assetID = substr($entityID, 6);
            $asset   = $this->loadModel('gitfox')->request("/artifacts/assets/{$assetID}");

            $assetList = new stdclass();
            $assetList->data = array($asset);

            $assetList->pager = new stdclass();
            $assetList->pager->total    = 1;
            $assetList->pager->pageSize = $pager->recPerPage;
            $assetList->pager->page     = $pager->pageID;
        }
        else
        {
            $assetList = $this->loadModel('gitfox')->request('/artifacts/assets/list', 'POST', $params);
        }
        if(!empty($assetList) && !empty($assetList->pager) && !is_null($pager))
        {
            $pager->recTotal   = $assetList->pager->total;
            $pager->recPerPage = $assetList->pager->pageSize;
            $pager->pageID     = $assetList->pager->page;
        }
        if(empty($assetList) || empty($assetList->data)) return array();

        foreach($assetList->data as $asset)
        {
            $asset->group         = isset($asset->metadata) && !empty($asset->metadata->group) ? $asset->metadata->group : '';
            $asset->name          = $asset->format == 'container' ? $asset->metadata->image . ':' . $asset->metadata->version : $asset->path;
            $asset->path          = $asset->group;
            $asset->version       = isset($asset->metadata) ? $asset->metadata->version : '';
            $asset->checkValue    = empty($asset->checksum) ? '' : $asset->checksum->md5;
            $asset->size          = empty($asset->size)     ? 0 : $this->parseArtifactSize((string)$asset->size);
            $asset->artifactLibID = $artifactLibID;
            $asset->package       = $asset->format == 'container' ? $asset->metadata->image : zget($asset, 'package');

            $arches = array();
            if(!empty($asset->images)) foreach($asset->images as $image) $arches[] = $image->os . '/' . $image->arch;

            $asset->sysArchFull = implode(', ', $arches);
            $asset->sysArch     = count($arches) > 1 ? $this->lang->artifact->multiArch : $asset->sysArchFull;
        }
        return $assetList->data;
    }

    /**
     * 回收站恢复.
     * Restore artifact from recycle.
     *
     * @param  object $action
     * @access public
     * @return bool
     */
    public function restoreEntity(object $action): bool
    {
        if(empty($action->objectType)) return false;

        if($action->objectType == 'artifactasset')
        {
            $entityID = 'asset.' . $action->objectID;
            $name     = $action->comment;
        }
        else
        {
            $comments = explode('|', $action->comment);
            if(empty($comments) || count($comments) < 3) return false;
            list($artifactLibID, $name, $entityID) = $comments;
        }

        $result = $this->loadModel('gitfox')->request('/artifacts/recycle/restore', 'POST', array('entityID' => $entityID));
        if(dao::isError())
        {
            $error = dao::getError();
            $this->app->control->sendError(empty($error['apiMessage']) ? $error : $error['apiMessage']);
        }
        if(empty($result)) return false;

        /* 在action表中更新action记录。 */
        /* Update action record in action table. */
        $this->dao->update(TABLE_ACTION)->set('extra')->eq(actionModel::BE_UNDELETED)->where('id')->eq($action->id)->exec();
        $this->loadModel('action')->create($action->objectType, $action->objectID, 'undeleted', '', $name);
        return !dao::isError();
    }

    /**
     * 判断指定的action.
     * Check if the action is clickable.
     *
     * @param  object $artifact
     * @param  string $action
     * @access public
     * @return bool
     */
    public function isClickable(object $artifact, string $action): bool
    {
        $action = strtolower($action);
        if($action == 'downloadartifact') return (!empty($artifact->format) && $artifact->format == 'file') || !empty($artifact->url);
        if($action == 'copycmd')          return !empty($artifact->format) && $artifact->format == 'container';
        if($action == 'editartifact')     return !empty($artifact->format) && $artifact->format == 'file';
        if($action == 'moveartifact')     return !empty($artifact->format) && $artifact->format == 'file';

        return true;
    }

    /**
     * 通过产品ID获取制品库信息。
     * Get artifactrepo by product ID.
     *
     * @param  int    $productID
     * @access public
     * @return array
     */
    public function getLibsByProduct(int $productID): array
    {
        if(empty($productID)) return array();
        $repoIdList = array();
        if(!$this->app->user->admin)
        {
            $repoIdList = $this->loadModel('repo')->getRepoPairs();
            if($repoIdList) $repoIdList = array_keys($repoIdList);
        }

        return $this->dao->select('t1.*')->from(TABLE_ARTIFACT)->alias('t1')
            ->innerJoin(TABLE_REPO)->alias('t2')->on('t1.`repoID` = t2.id')
            ->andWhere("FIND_IN_SET({$productID}, t2.`product`)")
            ->andWhere('t1.deleted')->eq(0)
            ->andWhere('t1.scope')->eq('repo')
            ->beginIf(!empty($repoIdList))->andWhere('t1.`repoID`')->in($repoIdList)->fi()
            ->fetchAll('id');
    }

    /**
     * 获取制品列表。
     * Get artifact list.
     *
     * @param  array $assetIdList
     * @access public
     * @return array
     */
    public function getAssetByIdList(array $assetIdList = array()): array
    {
        $idList = array();
        foreach($assetIdList as $id) if(is_int($id)) $idList[] = $id;
        return $this->dao->select('t1.*, t2.size, t3.name as `groupName`, t5.name as `packageName`, t4.version')->from(TABLE_ARTIFACTASSET)->alias('t1')
            ->leftJoin(TABLE_ARTIFACTBLOBS)->alias('t2')->on('t1.id = t2.`assetID`')
            ->leftJoin(TABLE_ARTIFACTGROUPS)->alias('t3')->on('t1.`groupID` = t3.id')
            ->leftJoin(TABLE_ARTIFACTVERSIONS)->alias('t4')->on('t1.`versionID` = t4.id')
            ->leftJoin(TABLE_ARTIFACTPACKAGES)->alias('t5')->on('t4.`packageID` = t5.id')
            ->where('t1.deleted')->eq(0)
            ->andWhere('t1.id')->in($idList)
            ->fetchAll();
    }

    /**
     * 解析制品大小。
     * Parse artifact size.
     *
     * @param  string $size
     * @access public
     * @return string
     */
    public function parseArtifactSize(string $size): string
    {
        if(!$size) return '';
        if($size < 1024) return $size . 'B';
        if($size < 1024 * 1024) return round($size / 1024, 2) . 'KB';
        if($size < 1024 * 1024 * 1024) return round($size / 1024 / 1024, 2) . 'MB';
        return round($size / 1024 / 1024 / 1024, 2) . 'GB';
    }

    /**
     * 通过repoID获取制品库信息。
     * Get artifact repo by repo ID.
     *
     * @param  int $repoID
     * @access public
     * @return array
     */
    public function getByRepoID(int $repoID): array
    {
        return $this->dao->select('*')->from(TABLE_ARTIFACT)
            ->where('deleted')->eq(0)
            ->andWhere('scope')->eq('repo')
            ->andWhere('`repoID`')->eq($repoID)
            ->fetchAll('id');
    }

    /**
     * 通过scope获取制品库信息。
     * getListByScope
     *
     * @param  string $scope
     * @param  string $type
     * @param  array $spaceIdList
     * @param  array $repoIdList
     * @access public
     * @return array
     */
    public function getLibListByScope(string $scope, string $type = '', array $spaceIdList = array(), array $repoIdList = array()): array
    {
        return $this->dao->select('*')->from(TABLE_ARTIFACT)
            ->where('deleted')->eq(0)
            ->andWhere('scope')->eq($scope)
            ->beginIF(!empty($spaceIdList))->andWhere('`spaceID`')->in($spaceIdList)->fi()
            ->beginIF(!empty($repoIdList) && in_array($scope, array('repo', 'all')))->andWhere('`repoID`')->in($repoIdList)->fi()
            ->beginIF($type)->andWhere('type')->eq($type)->fi()
            ->fetchAll('id');
    }

    /**
     * 组装制品库选择器树。
     * Build artifact repo picker tree.
     *
     * @param  array $spaces
     * @param  array $repos
     * @param  array $artifactLibs
     * @access protected
     * @return array
     */
    public function buildArtifactLibPickerItems(array $spaces, array $repos, array $artifactLibs): array
    {
        $artifactLibSpaces = array();
        $artifactLibRepos  = array();
        foreach($artifactLibs as $artifactLib)
        {
            if(empty($artifactLib->spaceID)) continue;

            if(empty($artifactLib->repoID))
            {
                $artifactLibSpaces[$artifactLib->spaceID][] = $artifactLib;
            }
            else
            {
                $artifactLibRepos[$artifactLib->spaceID][$artifactLib->repoID][] = $artifactLib;
            }
        }

        $items = array();
        foreach($spaces as $spaceID => $spaceName)
        {
            $children = array();
            if(!empty($artifactLibSpaces[$spaceID]) && !isset($artifactLibRepos[$spaceID]))
            {
                foreach($artifactLibSpaces[$spaceID] as $spaceArtifactLib)
                {
                    $children[] = array('text' => $spaceArtifactLib->name, 'value' => $spaceArtifactLib->id, 'keys' => $spaceArtifactLib->name);
                }
            }

            if(isset($artifactLibRepos[$spaceID]))
            {
                foreach($artifactLibRepos[$spaceID] as $repoID => $repoArtifactLibs)
                {
                    if(!isset($repos[$repoID])) continue;
                    $repoName = $repos[$repoID];

                    $repoItems = array();
                    foreach($repoArtifactLibs as $repoArtifactLib)
                    {
                        $repoItems[] = array('text' => $repoArtifactLib->name, 'value' => $repoArtifactLib->id, 'keys' => $repoArtifactLib->name);
                    }
                    $children[] = array('text' => array('html' => "{$repoName}<span class='ml-1 label text-ellipsis'>{$this->lang->repo->common}</span>", 'class' => 'text-clip'), 'disabled' => true, 'items' => $repoItems);
                }
            }

            if(empty($children)) continue;

            $items[] = array
            (
                'text'     => array('html' => "{$spaceName}<span class='ml-1 label text-ellipsis'>{$this->lang->space->common}</span>", 'class' => 'text-clip'),
                'disabled' => true,
                'items'    => $children
            );
        }

        return $items;
    }

    /**
     * 获取目录名, 兼容Windows。
     * parseDirname
     *
     * @param  string $path
     * @access public
     * @return string
     */
    public function parseDirname(string $path): string
    {
        $path = dirname($path);
        return str_replace('\\', '/', $path);
    }
}
