<?php
/**
 * The ping entry point of ZenTaoPMS.
 *
 * @copyright   Copyright 2009-2023 禅道软件（青岛）有限公司(ZenTao Software (Qingdao) Co., Ltd. www.cnezsoft.com)
 * @license     ZPL(http://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      Chunsheng Wang <chunsheng@cnezsoft.com>
 * @package     entries
 * @version     1
 * @link        https://www.zentao.net
 */
class pingEntry extends entry
{
    /**
     * GET method.
     *
     * @access public
     * @return string
     */
    public function get()
    {
        $apiToken = $this->app->getRequestApiToken();
        if(str_starts_with($apiToken, 'at_')) return $this->send(200, array('token' => $apiToken, 'tokenLife' => null, 'permanent' => true));
        return $this->send(200, array('token' => session_id(), 'tokenLife' => (int)ini_get('session.gc_maxlifetime'), 'permanent' => false));
    }
}
