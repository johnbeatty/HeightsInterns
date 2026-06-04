&w.U<?php exit; ?>a:1:{s:7:"content";O:8:"stdClass":24:{s:2:"ID";i:1033;s:11:"post_author";s:1:"1";s:9:"post_date";s:19:"2011-08-28 14:48:19";s:13:"post_date_gmt";s:19:"2011-08-28 18:48:19";s:12:"post_content";s:3582:"<a href="http://heightsinterns.com/wp-content/uploads/2014/02/mdg-2014-banner4.jpg"><img class="alignright size-full wp-image-6885" alt="Maryland Day Gala 2014" src="http://heightsinterns.com/wp-content/uploads/2014/02/mdg-2014-banner4.jpg" width="705" height="200" /></a>

We commemorate the 1969 founding of The Heights at our annual  Maryland Day Gala. This year's gala is being held on Saturday, March 22, 2014, at the beautiful and historic Organization of American States, 17th Street &amp; Constitution Avenue in Washington, DC.

<b>Online registration sales are now closed.</b>

&lt;!--<!-- noformat on -->
<table border="0" cellspacing="15">
<tbody>
<tr>
<td style="vertical-align: top">
<div style="float: left;margin-right: 25px">Names:
</div>
<div style="float: left">Names of Guests:
</div></td>
<td rowspan="10"><img style="float: right" alt="" src="http://heightsinterns.com/wp-content/uploads/2014/02/gala-2014-rsvp-sidebar3.png" /></td>
</tr>
<tr>
<td class="spontypetd">
<div>1234<strong>Grand Patron</strong> (2 dinner tickets, 6 faculty sponsorships): $5,000

</div></td>
</tr>
<tr>
<td class="spontypetd">
<div>1234<strong>Benefactor</strong> (2 dinner tickets, 4 faculty sponsorships): $2,500

</div></td>
</tr>
<tr>
<td class="spontypetd">
<div>1234<strong>Patron</strong> (2 dinner tickets, 2 faculty sponsorships): $1000

</div></td>
</tr>
<tr>
<td class="spontypetd">
<div>1234<strong>Friend</strong> (2 dinner tickets, 1 faculty sponsorships): $500

</div></td>
</tr>
<tr>
<td class="spontypetd">
<div>1234<strong>Faculty Sponsorship(s)</strong>: $150

</div></td>
</tr>
<tr>
<td class="spontypetd">
<div>1234<strong>Individual Ticket(s)</strong>: $150

</div></td>
</tr>
<tr>
<td>We are unable to attend, but would like to send a gift: $
</td>
</tr>
<tr>
<td>
<div>Seating preference and notes: <textarea id="notes" rows="2"></textarea></div></td>
</tr>
</tbody>
</table>
<form action="https://secure.networkmerchants.com/cart/cart.php" method="POST">











</form>//  0)
    var donation = parseInt(jQuery('.donation').val());
  else
    var donation = 0;
  var total = donation +(jQuery('#sp1').val() * 5000) + (jQuery('#sp2').val() * 2500) + (jQuery('#sp3').val() * 1000) + (jQuery('#sp4').val() * 500) + (jQuery('#sp5').val() * 150) + (jQuery('#sp6').val() * 150);
  jQuery('#totalamount').val(total);
  var description = "Gala order. ";
  if(donation &gt; 0)
    description += "$" + donation + " donation. ";
  if(jQuery('#sp1').val() &gt; 0)
    description += jQuery('#sp1').val() + " grand patron orders. ";
  if(jQuery('#sp2').val() &gt; 0)
    description += jQuery('#sp2').val() + " benefactor orders. ";
  if(jQuery('#sp3').val() &gt; 0)
    description += jQuery('#sp3').val() + " patron orders. ";
  if(jQuery('#sp4').val() &gt; 0)
    description += jQuery('#sp4').val() + " friend order. ";
  if(jQuery('#sp5').val() &gt; 0)
    description += jQuery('#sp5').val() + " faculty sponsorships. ";
  if(jQuery('#sp6').val() &gt; 0)
    description += jQuery('#sp6').val() + " individual tickets. ";
  jQuery('#totaldescription').val(description);
}

total();
jQuery('.donation,.numtickets').keyup(function() { total(); });
jQuery('.donation,.numtickets').change(function() { total(); });
jQuery('#names').keyup(function() {
  var names = jQuery('#names').val();
  jQuery('.names').val(names);
});
jQuery('#guests,#notes').keyup(function() {
  var comments = jQuery('#guests').val() + '; ' + jQuery('#notes').val();
  jQuery('.comments').val(comments);
});
jQuery('.entrytitle, #crumbs').remove();
// ]]&gt;
<!-- noformat off -->--&gt;";s:10:"post_title";s:17:"Maryland Day Gala";s:12:"post_excerpt";s:0:"";s:11:"post_status";s:7:"publish";s:14:"comment_status";s:6:"closed";s:11:"ping_status";s:6:"closed";s:13:"post_password";s:0:"";s:9:"post_name";s:4:"gala";s:7:"to_ping";s:0:"";s:6:"pinged";s:0:"";s:13:"post_modified";s:19:"2011-08-28 14:48:19";s:17:"post_modified_gmt";s:19:"2011-08-28 18:48:19";s:21:"post_content_filtered";s:0:"";s:11:"post_parent";i:213;s:4:"guid";s:33:"http://www.heights.edu/dev2/gala/";s:10:"menu_order";i:0;s:9:"post_type";s:4:"page";s:14:"post_mime_type";s:0:"";s:13:"comment_count";s:1:"0";s:6:"filter";s:3:"raw";}}