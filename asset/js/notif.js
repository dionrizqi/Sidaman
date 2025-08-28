if (!window.jQuery) {
    alert('Need Jquery');
} else {
    if(localStorage.getItem('modalRelatedContent')==0){
    $.ajax({ url: 'modul/mod_notif/aksi_notif2.php', dataType: 'JSON', type: 'GET', data: { module: 'list' }, success: function (result) {  if (result.success&& result.count>0) { $('body').append($('<DIV>').addClass('modal fade right').on('hide.bs.modal',function(){localStorage.setItem('modalRelatedContent',1)}).attr('id', 'modalRelatedContent').attr('tabindex', -1).attr('role', 'dialog').attr('aria-labelledby', 'myModalLabel').attr('aria-hidden', true).attr('data-backdrop', 'static').attr('data-keyboard', false).append($('<DIV>').addClass('modal-dialog modal-side modal-bottom-right modal-notify modal-info').attr('role', 'document').append($('<DIV>').addClass('modal-content').append($('<DIV>').addClass('modal-header').append($('<button>').addClass('close').attr('type', 'button').attr('data-dismiss', 'modal').attr('aria-label', 'Close').html($('<span>').addClass('white-text').attr('aria-hidden', true).html("&times;"))).append($('<p>').addClass('heading').append($('<SPAN>').addClass('glyphicon glyphicon-gift')).append(' NOTIFIKASI'))).append($('<DIV>').addClass('modal-body').html(function(){var a=$('<div>');a.addClass('list-group');$.each(result.data,function(i){var det=$('<div>').html(nl2br(result.data[i].detail)).hide();a.append($('<a>').attr('href','#').click(function(){det.fadeToggle();return;}).addClass('list-group-item list-group-item-action').html('['+result.data[i].usercreate+'] '+result.data[i].subject)).append(det)}); return a;})).append($('<DIV>').addClass('modal-footer justify-content-center').html('Harap di baca dengan seksama')))).modal()) } } });
    function nl2br (str, is_xhtml) {   
        var breakTag = (is_xhtml || typeof is_xhtml === 'undefined') ? '<br />' : '<br>';    
        return (str + '').replace(/([^>\r\n]?)(\r\n|\n\r|\r|\n)/g, '$1'+ breakTag +'$2');
    };}
}
 