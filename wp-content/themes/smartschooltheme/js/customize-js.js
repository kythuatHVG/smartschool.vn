jQuery(document).ready(function($) {
	setTimeout(function(){
		function checkMinheight(e) {
			var t = 0,
			r = jQuery(e);
			jQuery(r).each(function() {
				var e = parseInt(jQuery(this).css("height"));
				t < e && (t = e)
			}), t += 1, jQuery(r).each(function() {
				jQuery(this).css("height", t + "px")
				    // jQuery(this).css("overflow","hidden")
				})
		}	
		checkMinheight('.item-gv');
	},500);

});