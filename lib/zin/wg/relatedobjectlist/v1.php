<?php
declare(strict_types=1);
namespace zin;

require_once dirname(__DIR__) . DS . 'relatedlist' . DS . 'v1.php';

class relatedObjectList extends relatedList
{
    protected static array $defineProps = array
    (
        'objectID'       => '?int',                //主动关联对象ID
        'objectType'     => '?string',             //主动关联对象类型
        'relatedObjects' => '?array',              //被关联对象列表
        'browseType'     => '?string="byRelation"' //浏览类型 byRelation|byObject
    );

    public static function getPageCSS(): ?string
    {
        return <<<'CSS'
        li.objectItem div.listitem span.is-empty {display: none !important;}
        CSS;
    }

    public static function getPageJS(): ?string
    {
        global $lang;
        return <<<JS
        window.removeObject = function(e)
        {
            const obj   = $(e.target).closest('li').find('.removeObject');
            const ul    = obj.closest('ul');
            const group = ul.closest('li');
            const count = parseInt(group.find('.relation-count').text(), 10);
            zui.Modal.confirm({message: `{$lang->custom->removeObjectTip}`, icon:'icon-exclamation-sign', iconClass: 'warning-pale rounded-full icon-2x'}).then((res) =>
            {
                if(res)
                {
                    $.get(obj.attr('data-url'), function(result)
                    {
                        if(result && result.result == 'fail')
                        {
                            const message = Array.isArray(result.message) ? result.message.join('<br>') : result.message;
                            return zui.Modal.alert({message});
                        }

                        if(result && result.load)
                        {
                            if(typeof loadCurrentPage == 'function') loadCurrentPage();
                            else location.reload();
                            return;
                        }

                        obj.closest('li').remove();
                        if(!isNaN(count)) group.find('.relation-count').text(Math.max(count - 1, 0));
                        if(ul.find('li').length == 0) group.remove();
                    });
                }
            });
        };
        JS;
    }

    protected function getObjectItem(int $relatedObjectID, string $relatedObjectType, array $relatedObjectInfo, string $relationName, string $relationType, string $browseType): object
    {
        global $config, $lang, $app;
        $objectID   = $this->prop('objectID');
        $objectType = $this->prop('objectType');
        $title      = $relatedObjectInfo['title'];

        $itemType = $relationName;
        if($browseType == 'byRelation')
        {
            $relatedObjectTypeList = $config->custom->relateObjectList;
            if(helper::hasFeature('devops')) $relatedObjectTypeList['commit'] = $config->custom->relateObjectList['repocommit'];
            if(!isset($relatedObjectTypeList[$relatedObjectType])) $relatedObjectTypeList[$relatedObjectType] = $app->loadLang($relatedObjectType)->$relatedObjectType->common;
            $itemType = $relatedObjectTypeList[$relatedObjectType];
        }

        $item = new stdClass();
        $item->id         = $relatedObjectID;
        $item->title      = "#$relatedObjectID $title";
        $item->type       = $itemType;
        $item->url        = !empty($relatedObjectInfo['url']) ? $relatedObjectInfo['url'] : null;
        $item->titleAttrs = !empty($relatedObjectInfo['url']) && !in_array($relatedObjectType, array('repocommit', 'commit', 'mr', 'release', 'build')) ? array('data-toggle' => 'modal', 'data-size' => 'lg') : null;
        $item->titleAttrs = !empty($relatedObjectInfo['url']) && $relatedObjectType == 'build' ? array('data-app' => zget($relatedObjectInfo, 'tab', '')) : null;
        if(isset($relatedObjectInfo['status'])) $item->status = $relatedObjectInfo['status'];

        if(hasPriv('custom', 'removeObjects'))
        {
            /* 系统根据关闭原因自动建立的重复关联（relation = repetition && system = 1）与内置关系一样不能解除。*/
            $disabled        = ($relationType == 'default' || !empty($relatedObjectInfo['system'])) ? 'disabled' : '';

            /* 外部数据不支持按记录 ID 删除：removeRelationByID() 不会清理关系对应的外部数据。*/
            /* Do not remove external data by relation ID: removeRelationByID() won't clean up zt_relationexternaldata. */
            $relationID      = $relatedObjectType == 'external' ? 0 : (int)zget($relatedObjectInfo, 'relationID', 0);
            $relationIDParam = $relationID > 0 ? "&relationID=$relationID" : '';
            $removeObjectUrl = createLink('custom', 'removeObjects', "objectID=$objectID&objectType=$objectType&relationName=$relationName&relatedObjectID=$relatedObjectID&relatedObjectType=$relatedObjectType$relationIDParam");

            $btn = array
            (
                'class'       => "removeObject text-primary $disabled",
                'icon'        => 'unlink',
                'data-on'     => 'click',
                'data-url'    => $removeObjectUrl,
                'data-params' => 'event',
                'data-call'   => $disabled ? null : 'removeObject',
                'hint'        => $disabled ? $lang->custom->defaultRelation : $lang->custom->removeObjects
            );
            $item->actions = array($btn);
        }

        return $item;
    }

    protected function getCommonItem(string $type, array $group, object $item): array
    {
        global $app;
        $isEn = $app->getClientLang() == 'en';

        $title = '';
        if(isset($item->title)) $title = $item->title;
        if(isset($item->name))  $title = $item->name;

        $info = array
        (
            'title'      => $title,
            'hint'       => $title,
            'titleAttrs' => $item->titleAttrs,
            'leading'    => array('html' => wg(idLabel::create($item->type, array('class' => 'text-clip text-left', 'style' => $isEn ? '' : array('max-width' => '45px'))))->render()),
            'url'        => $item->url,
            'class'      => 'objectItem',
            'actions'    => isset($item->actions) ? $item->actions : array()
        );
        return $info;
    }

    protected function created()
    {
        $relatedObjects = $this->prop('relatedObjects', data('relatedObjects'));
        if(!$relatedObjects) return;

        $browseType = $this->prop('browseType', data('browseType'));

        global $config, $app, $lang;
        $data = array();
        if($browseType == 'byRelation')
        {
            foreach($relatedObjects as $relationNameAndType => $relatedObjectList)
            {
                $nameAndType  = explode('_', $relationNameAndType, 2);
                $relationType = $nameAndType[0]; //default是内置关系，custom是用户自定义关系
                $relationName = $nameAndType[1];

                $relatedObjectItems = array();
                foreach($relatedObjectList as $relatedObjectType => $relatedObjectPairs)
                {
                    foreach($relatedObjectPairs as $relatedObjectID => $relatedObjectInfo) $relatedObjectItems[] = $this->getObjectItem($relatedObjectID, $relatedObjectType, $relatedObjectInfo, (string)$relationName, $relationType, $browseType);
                }

                $data[$relationNameAndType] = array
                (
                    'title'   => $relationName,
                    'items'   => $relatedObjectItems
                );
            }
        }
        if($browseType == 'byObject')
        {
            foreach($relatedObjects as $relatedObjectType => $relatedObjectList)
            {
                $relatedObjectItems = array();
                foreach($relatedObjectList as $relationNameAndType => $relatedObjectPairs)
                {
                    $nameAndType  = explode('_', $relationNameAndType, 2);
                    $relationType = $nameAndType[0]; //default是内置关系，custom是用户自定义关系
                    $relationName = $nameAndType[1];

                    foreach($relatedObjectPairs as $relatedObjectID => $relatedObjectInfo) $relatedObjectItems[] = $this->getObjectItem($relatedObjectID, $relatedObjectType, $relatedObjectInfo, (string)$relationName, $relationType, $browseType);
                }

                $relatedObjectTypePairs = $config->custom->relateObjectList;
                if(helper::hasFeature('devops')) $relatedObjectTypePairs['commit'] = $config->custom->relateObjectList['repocommit'];
                if($relatedObjectType == 'external') $relatedObjectTypePairs['external'] = $lang->custom->relatedExternalData;
                if(!isset($relatedObjectTypePairs[$relatedObjectType])) $relatedObjectTypePairs[$relatedObjectType] = $app->loadLang($relatedObjectType)->$relatedObjectType->common;
                $data[$relatedObjectType] = array
                (
                    'title'   => $relatedObjectTypePairs[$relatedObjectType],
                    'items'   => $relatedObjectItems
                );
            }
        }

        $this->setProp('data', $data);
    }

    protected function build()
    {
        global $lang, $app;
        $list = parent::build();
        $list->add(set::hoverItemActions());

        $objectID       = $this->prop('objectID');
        $objectType     = $this->prop('objectType');
        $relatedObjects = $this->prop('relatedObjects', data('relatedObjects'));
        $btn = hasPriv('custom', 'relateObject') ? btn
        (
            set::url('custom', 'relateObject', "objectID=$objectID&objectType=$objectType&relatedObjectType=$objectType"),
            set::icon('plus'),
            set::size('sm'),
            set::type('secondary'),
            setClass('my-2'),
            setData(array('toggle' => 'modal', 'size' => 'lg')),
            setID('linkButton'),
            $lang->custom->relateObject
        ) : null;
        $graphBtn = hasPriv('custom', 'showRelationGraph') && !empty($relatedObjects) ? btn
        (
            set::url('custom', 'showRelationGraph', "objectID=$objectID&objectType=$objectType"),
            set::icon('treemap'),
            set::size('sm'),
            set::type('secondary'),
            setClass('my-2'),
            setClass($btn ? 'pull-right' : ''),
            setData(array('toggle' => 'modal', 'size' => 'lg')),
            setID('graphButton'),
            $app->loadLang('custom')->custom->relationGraph
        ) : null;
        return array($btn, $graphBtn, $list);
    }
}
