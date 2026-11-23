<?php
/**
 * AI app traditional Chinese language overrides.
 * 共用簡體語言定義，覆寫批量編輯回填提示。
 */
include __DIR__ . '/zh-cn.php';

$lang->aiapp->langData->batchEditExpired = '該批量編輯結果已失效，請在原頁面重新生成。';
$lang->aiapp->langData->batchEditReport  = '已套用 {applied} 個欄位，略過 {skipped} 項，失敗 {failed} 項。';
$lang->aiapp->langData->batchEditSkipped = '部分修改未能套用，請檢查表單後重試。';
$lang->aiapp->langData->batchEditStepsTip = '步驟與預期結果使用對應的編號（1.、1.1.、1.2.），保留分組和換行。';
$lang->aiapp->langData->batchEditReasons = array
(
    'expired'           => '原表單已關閉或發生變化，請重新生成。',
    'invalidResult'     => '傳回的資料格式不正確。',
    'missingID'         => '部分記錄缺少識別碼。',
    'unknownID'         => '部分記錄已不在原表單中。',
    'duplicateID'       => '傳回的記錄識別碼重複。',
    'notEditable'       => '部分欄位目前不可編輯。',
    'invalidValue'      => '部分值不符合欄位要求。',
    'unconfirmedOption' => '部分選項尚未確認，請等待選項載入後重新生成。',
    'dependencyError'   => '關聯選項載入失敗，後續欄位未套用，請檢查表單後重試。',
    'pendingOptions'    => '關聯選項載入逾時，後續欄位未套用，請等待載入完成後重試。',
    'unsupportedControl'=> '部分控制項暫不支援自動回填。',
    'rejected'          => '部分值被表單控制項拒絕。',
    'controlError'      => '部分控制項回填失敗，請檢查表單。'
);
