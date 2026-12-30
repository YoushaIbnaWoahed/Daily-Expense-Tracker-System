$(function() {
    $('.easypiechart').each(function() {
        $(this).easyPieChart({ scaleColor: false, barColor: $(this).data('color') });
    });
});
