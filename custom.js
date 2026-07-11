(function($) {
$(function() {
    $('#billing_date2, #billing__time1, #billing__time2').addClass('field-date-time');
    
    $('#billing_date2').attr('type', 'date');
    $('#billing__time1').attr('type', 'time');
    $('#billing__time2').attr('type', 'time');
})
})(jQuery);