
	<?php 	include 'includes/footer.php'; 
			include 'includes/widgets/user_count.php';
	?>
	<div class='text-center'><br>
	<p style='color: gray;'><em>logos used on this site may not be authorized by, sponsored by, or associated with the trademark owner.</em></p>
	</div>
    <script type="text/javascript">
	jQuery(document).ready(function(){
		/*
		jQuery("#link_raise").click(function(){
			
			jQuery.post("store.php?qty-raise="+jQuery(this).data("id"), {}, function(e){
				jQuery("#show-qtd").html(eval(jQuery("#show-qtd").html())+1);
				jQuery(".showprice").html(eval(jQuery("#link_raise").data("price"))*eval(jQuery("#show-qtd").html()));
				var tot = e.split('TOTALPRICE');
				jQuery("#showtotalprice").html(tot[3]);
			});
		});
		jQuery("#link_lower").click(function(){
			jQuery.post("store.php?qty-lower="+jQuery(this).data("id"), {}, function(e){
				if(eval(jQuery("#show-qtd").html())-1 > 0){
					jQuery("#show-qtd").html(eval(jQuery("#show-qtd").html())-1);
					jQuery(".showprice").html(eval(jQuery("#link_lower").data("price"))*eval(jQuery("#show-qtd").html()));
					var tot = e.split('TOTALPRICE');
					jQuery("#showtotalprice").html(tot[5]);
				}else{
					window.open('<?php $_SERVER['PHP_SELF']?>', '_parent');
				}
			});
		});*/
	});
	
	(function($){
		
		$("document").ready(function(){
			
			bind_add();
			
			bind_qty();
			
		});
		
		//---bind plus/minus
		
		function bind_qty(){
			
			$(".raise").click(function(){
				
				var p_id = $(this).data("id");
				
				add_to_cart(p_id);
				
			});
			
			$(".lower").click(function(){
				
				var p_id = $(this).data("id");
				
				add_to_cart(p_id,true);
				
			});
			
		}
		
		//---bind add
		
		function bind_add(){
			
			$(".add_item").click(function(){
				
				var p_id = $(this).data('p_id');
				
				$(this).addClass("disabled");
				
				$("[data-p_id="+ p_id +"]").addClass("disabled");
				
				add_to_cart(p_id);
				
			});
			
		}
		
		//---cart add
		
		function add_to_cart(p_id,minus){
			
			var added;
			
			var qs = (minus) ? "&minus=true" : "";
			
			var add = $.get("/add-to-cart.php?add_cart=" + p_id + qs + "&t=" + new Date().getTime(),function(response){
				
				added = response;
				
			}); 
			
			add.complete(function(){
								
				$("#mini_cart").replaceWith(added);
				
				var total = $("#mini_cart").data("total_items");
				
				var plural = (total > 1) ? "s" : "";
				
				$(".item_text").remove();
				
				$("#total_items").empty();
				
				$("#total_items").html(total + ' <span class="item_text">Item'+ plural +'</span> <span class="glyphicon glyphicon-shopping-cart"></span><span class="caret"></span>');
				
				$("#mini_cart").show();
				
				bind_qty();
								
			});
			
		}
		
	})(jQuery);
	
    </script>
    
</body>
</html>