<div class="text-center" style= 'padding-top:30px'>

	<div class="inner">
		<?php
		$user_count = user_count();
		$suffix = ($user_count != 1) ? '' : '';
		?>
		There are currently <?php echo $user_count; ?> registered users<?php echo $suffix; ?>.
	</div>
</div>