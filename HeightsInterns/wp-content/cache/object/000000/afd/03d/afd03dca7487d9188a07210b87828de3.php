&w.U<?php exit; ?>a:1:{s:7:"content";O:8:"stdClass":24:{s:2:"ID";i:6762;s:11:"post_author";s:1:"1";s:9:"post_date";s:19:"2014-02-06 15:21:09";s:13:"post_date_gmt";s:19:"2014-02-06 20:21:09";s:12:"post_content";s:3004:"<!-- noformat on -->
<p>Payments can be made in full or through FACTS. <strong>Sign up is preferably done at the time of re-enrollment each year.</strong> At the beginning of the school year, the meal plan may be purchased here with a secure e-check or a credit card. Please understand that payments made by credit card incur a processing fee of 2.9% of the balance.<br />
<form action="https://pcisecure.diamondmindschools.com/cart/cart.php" method="POST">
    
    
    
    
    
    
    
    
    
    
    
    <!-- or "Heightswebadmin" -->
Lunch Plan:

    Daily
    Tuesdays &amp; Thursdays Only

<br /><br />
Payment Method:

    E-Check
    Credit Card

<br /><br />
<span id="fee_container">
    <br />
    Plan Cost: $<span id="cost"></span><br />
    2.9% Processing Fee: $<span id="fee"></span>
</span>
<br />
<strong>Total: $<span id="total">975.00</strong></span>
<br /><br />
<span id="fee_ack">
     <span id="req" style="color: #921e25"><strong>Required</strong></span> - I understand and acknowledge that I will be charged a 2.9 percent processing fee for paying by credit card and that The Heights does not accept payment from a debit, prepaid, or bank check card (which acts as either debit or credit).<br /><br />
</span>

</form>

    function calcPrice() {
        var isCC = jQuery("#lunch_payment").val() == "credit_card";
        var fee = 0;
        var cost = parseFloat(jQuery("#lunch_plan").val());
        if (isCC) {
            jQuery("#payment_type").val("Heightswebadmin");
            fee = Math.round(cost * .029 * 100)/100;
            jQuery("#fee").html(fee.toFixed(2));
            jQuery("#cost").html(cost.toFixed(2));
            jQuery("#fee_check").prop("checked", false);
            jQuery("#fee_container").slideDown();
            jQuery("#submit").fadeOut();
            jQuery("#fee_ack").fadeIn();
        } else {
            jQuery("#payment_type").val("Heightswebach");
            jQuery("#fee_container").slideUp();
            jQuery("#fee_ack").fadeOut();
            jQuery("#submit").fadeIn();
        }
        total = fee + cost;
        jQuery("#total").html(total.toFixed(2));
        jQuery("[name='amount']").val(total.toFixed(2));

        var orderDescr = jQuery("[name='order_description']");
        if (jQuery('#lunch_plan&gt;option:selected').text() === "Daily") {
            orderDescr.val("Daily Lunch");
        } else {
            orderDescr.val("Tues Thurs Lunch");
        }
        if (isCC) {
            orderDescr.val(orderDescr.val() + " - Credit Card");
        } else {
            orderDescr.val(orderDescr.val() + " - ACH");
        }
    }

    jQuery("#lunch_plan").change(calcPrice);
    jQuery("#lunch_payment").change(calcPrice);
    jQuery("#fee_check").change(function() {
        if (jQuery("#fee_check").is(":checked")) {
            jQuery("#submit").fadeIn();
        } else {
            jQuery("#submit").fadeOut();
        }
    });

    jQuery("document").ready(calcPrice);

<!-- noformat off -->";s:10:"post_title";s:10:"Lunch Plan";s:12:"post_excerpt";s:0:"";s:11:"post_status";s:7:"publish";s:14:"comment_status";s:6:"closed";s:11:"ping_status";s:4:"open";s:13:"post_password";s:5:"hello";s:9:"post_name";s:10:"lunch-plan";s:7:"to_ping";s:0:"";s:6:"pinged";s:0:"";s:13:"post_modified";s:19:"2014-02-06 15:21:09";s:17:"post_modified_gmt";s:19:"2014-02-06 20:21:09";s:21:"post_content_filtered";s:0:"";s:11:"post_parent";i:100;s:4:"guid";s:36:"http://www.heights.edu/?page_id=6762";s:10:"menu_order";i:0;s:9:"post_type";s:4:"page";s:14:"post_mime_type";s:0:"";s:13:"comment_count";s:1:"0";s:6:"filter";s:3:"raw";}}