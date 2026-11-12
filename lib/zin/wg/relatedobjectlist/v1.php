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

                        /*
                          TODO【关联对象-解除关联-再次关联不展示】
                          现状：解除关联成功后只在前端手工删除 <li>、递减 .relation-count，并在分组为空时移除整个分组；
                                不消费返回结果里的 load 标记，也不重新拉取页面。服务端若未真正删除（或删除的范围与展示不一致），
                                页面会停留在“假解除”状态，后续再次关联时服务端查重跳过插入，刷新后列表里看不到该对象。
                          设计（伪代码）：
                            if(result && result.load)
                            {
                                // 服务端声明需要刷新时，由服务端数据重新渲染关联对象列表
                                if(typeof loadCurrentPage == 'function') loadCurrentPage();
                                else location.reload();
                                return;
                            }

                            // 兼容旧接口：保持现有手工移除逻辑
                            obj.closest('li').remove();
                            if(!isNaN(count)) group.find('.relation-count').text(Math.max(count - 1, 0));
                            if(ul.find('li').length == 0) group.remove();
                          备注：
                            - loadCurrentPage() 由 zin.js 导出到 window；非 zin 容器页面降级为 location.reload()。
                            - 刷新后列表与计数全部由服务端重绘，避免手工维护分组/计数与服务端数据不一致。
                        */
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
            /*
              TODO【关联对象-解除关联-再次关联不展示】
              现状：解除关联请求只带 objectID、objectType、relationName、relatedObjectID、relatedObjectType 五个参数，不带关系记录 ID。
                    custom::removeObjects() 按名称匹配关系定义，匹配不到时直接返回 true（不报错也不删除），
                    前端随后仍把条目从列表里移除，形成“页面已解除、数据库未解除”的假解除。
                    再次关联同一对象时，custom::relateObject() 的查重逻辑命中这条旧记录并跳过插入，
                    页面重新渲染后关联对象列表里看不到该对象。
              设计（伪代码）：
                $relationID = $relatedObjectType == 'external' ? 0 : (int)zget($relatedObjectInfo, 'relationID', 0);
                $removeObjectUrl = createLink('custom', 'removeObjects', "objectID={$objectID}&objectType={$objectType}&relationName={$relationName}&relatedObjectID={$relatedObjectID}&relatedObjectType={$relatedObjectType}&relationID={$relationID}");
              备注：
                - relationID 由 getRelatedObjectList() 写入每条关联对象数据（relationID = zt_relation 记录 ID），此处可直接取用。
                - 外部数据（relatedObjectType = external）不能传 relationID：removeRelationByID() 只删 zt_relation 记录，
                  不会清理 zt_relationexternaldata，需继续走按名称删除的 removeObjects()。
                - 传 relationID 后 extension 的 removeObjects() 走 removeRelationByID() 按记录精确删除；
                  即使 extension 为旧版本（?int $relationID = null 且用 !== null 判断），非 0 的 relationID 也能正确命中，不依赖关系名称匹配。
            */
            $removeObjectUrl = createLink('custom', 'removeObjects', "objectID=$objectID&objectType=$objectType&relationName=$relationName&relatedObjectID=$relatedObjectID&relatedObjectType=$relatedObjectType");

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
