/*
  TODO【功能配置-需求单位-确认即保存】bug#76925
  现状：flow.ui.js 的 setScaleFactor 只把系数写入隐藏域并关弹窗，还要点页面保存才落库。
  设计（伪代码）：
    // getDefaultConvertFactor、formatConvertFactor、changeHourPoint、cancelConvert 从 flow.ui.js 原样搬来
    setScaleFactor:
      if(!scaleFactor) return zui.Modal.alert(notempty);
      if(isNaN(scaleFactor) || Number(scaleFactor) <= 0) return zui.Modal.alert(isNumber);
      $('[name=scaleFactor]').val(scaleFactor);
      zui.Modal.hide();
      $('#storyUnitForm').submit();                     // 确认后直接走 storyUnit() 保存并换算
  备注：
    - 单位未变化时 changeHourPoint 清空系数并 return，不弹窗。
    - 提交目标必须是 storyUnitForm，不要再提交 flowForm。
*/
