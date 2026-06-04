¨Ü3U<?php exit; ?>a:1:{s:7:"content";O:8:"stdClass":24:{s:2:"ID";i:4935;s:11:"post_author";s:1:"1";s:9:"post_date";s:19:"2013-04-27 15:05:59";s:13:"post_date_gmt";s:19:"2013-04-27 19:05:59";s:12:"post_content";s:1285:"&nbsp;&nbsp;<span style="color:#921e25" id="req">Required</span> - I understand and acknowledge that I will be charged a 2.9 percent processing fee for paying by credit card and that The Heights does not accept payment from a debit, prepaid, or bank check card (which acts as either debit or credit).

Tuition Payment Amount


<form action="https://secure.networkmerchants.com/cart/cart.php" method="POST">            </form>


jQuery("#check1").click(function() {
  if(jQuery("#check1").is(":checked")) {
    jQuery('input[type="submit"]').removeAttr('disabled');
  }
  else {
    jQuery('input[type="submit"]').attr('disabled','disabled');
  }
});
jQuery('#prechargeamount').keyup(function() {
  var tuitionamount = jQuery('#prechargeamount').val() * 1;
  var chargeamount = tuitionamount * .029;
  var totalamount = tuitionamount + chargeamount;
  jQuery('#totalamount').val(totalamount);
  jQuery('#totaldescription').val('Tuition Payment ($' + tuitionamount.toFixed(2) + ') and CC Processing Fee ($' + chargeamount.toFixed(2) + ')');
});
jQuery("input").keyup(function(event) {
  var field = jQuery(this).val();
  field = field.replace(/[^0-9.]+/g,'');
  jQuery(this).val(field);
});
jQuery("body").keyup(function() {
  jQuery("input[type=submit]").val("Pay by Credit Card");
});
";s:10:"post_title";s:28:"Pay Tuition with Credit Card";s:12:"post_excerpt";s:0:"";s:11:"post_status";s:7:"publish";s:14:"comment_status";s:6:"closed";s:11:"ping_status";s:4:"open";s:13:"post_password";s:0:"";s:9:"post_name";s:28:"pay-tuition-with-credit-card";s:7:"to_ping";s:0:"";s:6:"pinged";s:0:"";s:13:"post_modified";s:19:"2013-04-27 15:05:59";s:17:"post_modified_gmt";s:19:"2013-04-27 19:05:59";s:21:"post_content_filtered";s:0:"";s:11:"post_parent";i:211;s:4:"guid";s:36:"http://www.heights.edu/?page_id=4935";s:10:"menu_order";i:0;s:9:"post_type";s:4:"page";s:14:"post_mime_type";s:0:"";s:13:"comment_count";s:1:"0";s:6:"filter";s:3:"raw";}}