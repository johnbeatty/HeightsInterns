U�5U<?php exit; ?>a:1:{s:7:"content";O:8:"stdClass":24:{s:2:"ID";i:5897;s:11:"post_author";s:1:"1";s:9:"post_date";s:19:"2013-10-01 15:25:42";s:13:"post_date_gmt";s:19:"2013-10-01 19:25:42";s:12:"post_content";s:4168:"Please select the Crescite Week trip from the following menu.  Then enter the dollar amount that you wish to pay and select the payment button at the bottom of the page. You will then be directed to a secure payment page.  Please have your contact and payment information available before beginning the payment process.

<!-- noformat on -->
  <span id="req" style="color: #921e25">Required</span> - I understand and acknowledge that I will be charged a 2.9 percent processing fee for paying by credit card and that The Heights does not accept payment from a debit, prepaid, or bank check card (which acts as either debit or credit).
<div style="overflow: auto;padding: 5px 0 5px 1px"><form style="float: left" action="https://secure.networkmerchants.com/cart/cart.php" method="POST">
<br />
Choose a Trip:
-East Meets West – Berlin (Germany) and Krakow (Poland)Prague and BudapestHistoric VirginiaWeird VA and MDThe Mountains of Georgia (supplies included)The Mountains of Georgia (no supplies)Great Smoky MountainsFlorida BaseballFlorida LacrosseBoats and Bullets
<br /><br />
<table>
<tbody>
<tr>
<td style="text-align:right;vertical-align:bottom">Enter a <strong>whole-dollar</strong> amount:</td>
<td style="vertical-align:bottom">$ </td>
</tr>
<tr>
<td style="text-align: right">2.9% Processing fee:</td>
<td><span id="fee"></span></td>
</tr>
<tr>
<td style="text-align: right">Total due:<strong></td>
<td><strong><span id="total"></span></strong></td>
</tr>
</tbody>
</table>
<br />



/* jQuery("#check1").click(function() {
    // checkbox  must be checked and there must be a valid menu selection:
    if(jQuery("#check1").is(":checked") &amp;&amp; (jQuery("#trip option:selected").text() != "-")) {
        jQuery('input[type="submit"]').removeAttr('disabled');
    } else {
        jQuery('input[type="submit"]').attr('disabled','disabled');
    }
}); */
function calcTripPrice() {
    var tripName;
    var subledger;
    var balance;
    var fee;
    var amount;
    var trips = {"0":0, "676":1785, "673":1800, "678":275, "671":40, "681":400, "681-":275, "682":200, "670":1050, "683":1050, "677":85};
    tripName = jQuery("#trip option:selected").text();
    subledger = jQuery('#trip').val();
    balance = jQuery('#balance').val() * 1;
    fee = Math.round(balance * .029 * 100)/100;
    amount = balance + fee;
    //console.log(tripName + ", " + subledger + ", " + amount );
    //jQuery('#balance').html("$" + balance);
    jQuery('#fee').html("$" + fee.toFixed(2));
    jQuery('#total').html("$" + amount.toFixed(2));
    //jQuery('#remove_me').remove();
    /* if(jQuery("#check1").is(":checked")) {
        jQuery('input[type="submit"]').removeAttr('disabled');
    }
    else {
        jQuery('input[type="submit"]').attr('disabled','disabled');
    } */
    jQuery("input[name='amount']").val(amount);
    jQuery("input[name='order_description']").val("Crescite Week: " + tripName + " (CC: $" + balance + " custom payment + $" + fee.toFixed(2) + " fee)");
    jQuery("input[name='merchant_defined_field_20']").val(subledger.slice(0,3));
}
jQuery('#trip').change(function() { calcTripPrice() });
jQuery('#balance').keyup(function() {
  var field = jQuery(this).val();
  field = field.replace(/[^0-9]+/g,'');
  jQuery(this).val(field);
  calcTripPrice();
});
jQuery("body").keyup(function() {
  jQuery("input[type=submit]").val("Pay by Credit Card");
});
function validateForm() {
    var msg ="";
    var formReady = true;
    if (!jQuery("#check1").is(":checked")) {
        msg += "nPlease agree to the credit card terms.n";
        formReady = false;
    }
    if (jQuery("#trip option:selected").text() == '-') {
        msg += "nPlease choose a trip.n";
        formReady = false;
    }
    if (!formReady) {
        alert(msg);
    }
    return formReady;
}
//reset the form on doc load:
jQuery(document).ready(function (){
    jQuery("#check1").prop('checked', false);
    jQuery("#trip").val('0');
    jQuery("#balance").val("");
    jQuery("input[name='amount']").val("");
    jQuery("input[name='order_description']").val("");
    jQuery("input[name='merchant_defined_field_20']").val("");
});

</form></div>
<!-- noformat off -->";s:10:"post_title";s:49:"Crescite Week Custom Balance Payment: Credit Card";s:12:"post_excerpt";s:0:"";s:11:"post_status";s:7:"publish";s:14:"comment_status";s:6:"closed";s:11:"ping_status";s:4:"open";s:13:"post_password";s:0:"";s:9:"post_name";s:18:"balance-payment-cc";s:7:"to_ping";s:0:"";s:6:"pinged";s:0:"";s:13:"post_modified";s:19:"2013-10-01 15:25:42";s:17:"post_modified_gmt";s:19:"2013-10-01 19:25:42";s:21:"post_content_filtered";s:0:"";s:11:"post_parent";i:5887;s:4:"guid";s:36:"http://www.heights.edu/?page_id=5897";s:10:"menu_order";i:0;s:9:"post_type";s:4:"page";s:14:"post_mime_type";s:0:"";s:13:"comment_count";s:1:"0";s:6:"filter";s:3:"raw";}}