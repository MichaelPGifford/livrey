<?php
include 'core/init.php';
include 'includes/overall/jobs-header.php';
?>
<script type="text/javascript">
    function toggle_visibility(id) 
    {
        var e = document.getElementById(id);
        if ( e.style.display == 'block' )
            e.style.display = 'none';
        else
            e.style.display = 'block';
    }
</script>
<div class='col-xs-12' >
<br><br><br><br><br>

<ul style='border:1px solid gray; border-radius:3px;' class='list-unstyled col-xs-9 col-xs-offset-1'>
<li class='col-xs-9 col-xs-offset-1'>
<p onclick='toggle_visibility' class='lead'>What type of payment do you accept?</p>

<p style='display:block;' id='id'>We accept credit, cards, debit cards and PayPal.</p>

</li>
<li style='border-bottom:1px solid gray;'><br><br><br><br></li>

<li class='col-xs-9 col-xs-offset-1'>
<p class='lead'>What type of payment do you accept?</p>

<p>We accept credit, cards, debit cards and PayPal.</p>

</li>

</ul>

<?php include 'includes/overall/footer.php'; ?>