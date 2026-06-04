&w.U<?php exit; ?>a:1:{s:7:"content";O:8:"stdClass":24:{s:2:"ID";i:5891;s:11:"post_author";s:1:"1";s:9:"post_date";s:19:"2013-10-01 15:23:19";s:13:"post_date_gmt";s:19:"2013-10-01 19:23:19";s:12:"post_content";s:2383:"Please select the Crescite Week trip from the following menu.  Then enter the dollar amount that you wish to pay and select the payment button at the bottom of the page. You will then be directed to a secure payment page.  Please have your contact and payment information available before beginning the payment process.

<!-- noformat on -->
<div style="overflow: auto;padding: 5px 0 5px 1px">
<form style="float: left" action="https://pcisecure.diamondmindschools.com/cart/cart.php" method="POST">
Choose a Trip:<br />
    -
    East Meets West – Berlin (Germany) and Krakow (Poland)
    Prague and Budapest
    Historic Virginia
    Weird VA and MD
    The Mountains of Georgia (supplies included)
    The Mountains of Georgia (no supplies)
    Great Smoky Mountains
    Florida Baseball
    Florida Lacrosse
    Boats and Bullets
<br /><br />
Enter a <strong>whole-dollar</strong> amount: $ <br /><br />

function calcTripPrice() {
    var tripName;
    var subledger;
    //var amount;
    var trips = {"0":0, "676":1785, "673":1800, "678":275, "671":40, "681":400, "681-":275, "682":200, "670":1050, "683":1050, "677":85};
    tripName = jQuery("#trip option:selected").text();
    subledger = jQuery('#trip').val();
    //amount = trips[subledger];
    //console.log(tripName + ", " + subledger + ", " + amount );
    //jQuery('#remove_me').remove();
    if (jQuery("#trip option:selected").text() != '-') {
        jQuery('input[type="submit"]').removeAttr('disabled');
    }
    //jQuery('#balance').html("$" + amount);
    //jQuery("input[name='amount']").val(amount);
    jQuery("input[name='order_description']").val("Crescite Week: " + tripName + " (ACH: $" + jQuery('#amount').val() + " custom payment)");
    jQuery("input[name='merchant_defined_field_20']").val(subledger.slice(0,3));
}
jQuery('#trip').change(function() { calcTripPrice() });
jQuery('#amount').keyup(function() {
  var field = jQuery(this).val();
  field = field.replace(/[^0-9]+/g,'');
  jQuery(this).val(field);
  calcTripPrice();
});
//reset the form on doc load:
jQuery(document).ready(function (){
    jQuery("#trip").val('0');
    jQuery("input[name='amount']").val("");
    jQuery("input[name='order_description']").val("");
    jQuery("input[name='merchant_defined_field_20']").val("");
    jQuery('input[type="submit"]').attr('disabled','disabled');
});

</form></div>
<!-- noformat off -->";s:10:"post_title";s:45:"Crescite Week Custom Balance Payment: E-Check";s:12:"post_excerpt";s:0:"";s:11:"post_status";s:7:"publish";s:14:"comment_status";s:6:"closed";s:11:"ping_status";s:4:"open";s:13:"post_password";s:0:"";s:9:"post_name";s:19:"balance-payment-ach";s:7:"to_ping";s:0:"";s:6:"pinged";s:0:"";s:13:"post_modified";s:19:"2013-10-01 15:23:19";s:17:"post_modified_gmt";s:19:"2013-10-01 19:23:19";s:21:"post_content_filtered";s:0:"";s:11:"post_parent";i:5887;s:4:"guid";s:36:"http://www.heights.edu/?page_id=5891";s:10:"menu_order";i:0;s:9:"post_type";s:4:"page";s:14:"post_mime_type";s:0:"";s:13:"comment_count";s:1:"0";s:6:"filter";s:3:"raw";}}