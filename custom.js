(function($) {
$(function() {
    $('#billing_date2, #billing__time1, #billing__time2').addClass('field-date-time');

    $('#billing_date2').attr('type', 'date');
    $('#billing__time1').attr('type', 'time');
    $('#billing__time2').attr('type', 'time');

    var pickupMarkers = ['local_pickup', 'самовывоз', 'samovyvoz', 'pickup'];
    var $checkout = $('form.checkout');

    function normalize(value) {
        return String(value || '').toLowerCase();
    }

    function isPickupValue(value) {
        var normalizedValue = normalize(value);

        return pickupMarkers.some(function(marker) {
            return normalizedValue.indexOf(marker) !== -1;
        });
    }

    function getChosenDeliveryValue() {
        var values = [];

        $('input[name^="shipping_method"]:checked, input[name*="delivery"][type="radio"]:checked, input[name*="shipping"][type="radio"]:checked').each(function() {
            values.push($(this).val());
            values.push($(this).closest('li, label, .woocommerce-shipping-methods, .form-row').text());
        });

        $('select[name*="delivery"], select[name*="shipping"]').each(function() {
            values.push($(this).val());
            values.push($(this).find('option:selected').text());
        });

        return values.join(' ');
    }

    function updateDeliveryAddressVisibility() {
        var isPickup = isPickupValue(getChosenDeliveryValue());
        var $addressFields = $('#billing_address_1_field, #billing_address_2_field, #shipping_address_1_field, #shipping_address_2_field');

        $addressFields.toggleClass('gelikon-hidden-for-pickup', isPickup);
        $addressFields.find('input, textarea, select').prop('required', !isPickup).attr('aria-required', isPickup ? 'false' : 'true');

        if (isPickup) {
            $addressFields.removeClass('validate-required woocommerce-invalid woocommerce-invalid-required-field');
        }
    }

    function enhanceOrderReviewDeliveryBlock() {
        var $orderReview = $('#order_review');

        if (!$orderReview.length || $orderReview.hasClass('gelikon-order-review-enhanced')) {
            return;
        }

        $orderReview.addClass('gelikon-order-review-enhanced');

        var $deliveryChoices = $orderReview.find('.woocommerce-shipping-methods, [class*="delivery"] input[type="radio"]').first();
        var $target = $deliveryChoices.closest('tr, .form-row, .woocommerce-shipping-totals, .shipping, .delivery').first();

        if (!$target.length) {
            $target = $orderReview.find('.woocommerce-shipping-totals, .shipping').first();
        }

        if ($target.length && !$target.find('.gelikon-delivery-hint').length) {
            $target.addClass('gelikon-delivery-choice');
            $target.prepend('<div class="gelikon-delivery-title">Способ получения</div><div class="gelikon-delivery-hint">Выберите один вариант</div>');
        }
    }

    $checkout.on('change', 'input[name^="shipping_method"], input[name*="delivery"], input[name*="shipping"], select[name*="delivery"], select[name*="shipping"]', updateDeliveryAddressVisibility);
    $(document.body).on('updated_checkout', function() {
        updateDeliveryAddressVisibility();
        enhanceOrderReviewDeliveryBlock();
    });

    updateDeliveryAddressVisibility();
    enhanceOrderReviewDeliveryBlock();
});
})(jQuery);
