@extends('admin.paymentmaster')
@section('content')
@section('title','Dashboard')
<link href="{!! asset('admin_assets/css/payment.css') !!}" rel="stylesheet">
<style>
.pricing-container {
    margin: 3.7em auto;
}
.pricing-switcher .fieldset
{
    margin-top: 3.7em ;
}
></style>
<div class="pricing-container">
		<div class="pricing-switcher">
			<p class="fieldset">
				<input type="radio" name="duration-1" value="monthly" id="monthly-1" checked>
				<label for="monthly-1">Monthly</label>
				<input type="radio" name="duration-1" value="yearly" id="yearly-1">
				<label for="yearly-1" class="yearly">Yearly</label>
				<span class="switch"></span>
			</p>
		</div>
		<ul class="pricing-list bounce-invert">
      @foreach($basic as $plan)
      <?php 
      $val=($plan->monthly*$plan->discount_monthly)/100;
      $value=$plan->monthly-$val;
      $valyearly=($plan->yearly*$plan->discount_yearly)/100;
      $value_yearly=$plan->yearly-$valyearly;
      ?>
    <li>
    <div class="ribbon"><span>Discount </span></div>
				<ul class="pricing-wrapper">
					<li data-type="monthly" class="is-visible">
				
						<header class="pricing-header">
							<h2>{{$plan->package_name}}</h2>
							<div class="price">
								<!-- <span class="currency">&#8377;</span> -->
								<span class="promo">&#8377;{{$plan->monthly}}</span>
								<span class="value">&#8377;{{ $value}}</span>
								<span class="duration">user</span>
								<span class="duration">mo</span>
                <input type="hidden" id="price_{{$plan->package_name}}_m"  value="{{$value}}"/>
                <input type="hidden" id="package_name_{{$plan->package_name}}_m" value="{{$plan->package_name}}_m"/>
                <input type="hidden" id="package_{{$plan->package_name}}_m" value="{{$plan->package_name}}"/>
                
                <input type="hidden" id="{{$plan->package_name}}_package_m" value="{{ $value}}"/>
							</div>
						</header>
						<div class="pricing-body">
						<ul class="list-group ">
						<li>    <div class="input-groups">
  <input type="button" value="-" class="button-minus" data-field="quantity">
  <input type="number" step="1" max="" value="1" name="quantity" id="quantity_{{$plan->package_name}}_m"  class="quantity-field">
  <input type="button" value="+" class="button-plus" data-field="quantity">
</div>
</li>
</li>		
<?php  
$module = explode(',',$plan->module_name);

?>
@foreach($module as $modulename)
{!!$modulename!!}

@endforeach
  
<!--   
            		<li><em class="green">&#10003;</em> Employee Management</li>
								<li><em class="green">&#10003;</em> Attendance Management</li>
								<li><em class="green">&#10003;</em> Miss punch Management</li>
								<li><em class="green">&#10003;</em> Outdoor Managemnent</li>
								<li><em class="green">&#10003;</em> Leave Managemnent</li>
								<li><em class="red">&#10005;</em> Payroll Managemnent</li>
								<li><em class="green">&#10003;</em> Notice Managemnent</li>
								<li><em class="red">&#10005;</em> Policy Managemnent</li>
								<li><em class="green">&#10003;</em> Reports</li> -->
								
							</ul>
						</div>
						<footer class="pricing-footer">
            @if($sub_id!="")
            <a class="select"  id="{{$plan->package_name}}_m" onclick="orderId_genreate('{{$plan->package_name}}_m','{{$plan->package_name}}','{{$plan->package_id}}')">Select</a>
            @else 
              <a class="select pricing"  >Sign Up/Login</a>
              @endif
						</footer>
					</li>
					<li data-type="yearly" class="is-hidden">
						<header class="pricing-header">
            <h2>{{$plan->package_name}}</h2>
							<div class="price">
								<!-- <span class="currency">&#8377;</span> -->
								<span class="promo">&#8377;{{$plan->yearly}}</span>
								<span class="value">&#8377;{{$value_yearly}}</span>
								<span class="duration">user</span>
								<span class="duration">yr</span>
                <input type="hidden" id="price_{{$plan->package_name}}_y" value="{{$value_yearly}}"/>
                <input type="hidden" id="package_name_{{$plan->package_name}}_y" value="{{$plan->package_name}}_y"/>
                <input type="hidden" id="package_{{$plan->package_name}}_y" value="{{$plan->package_name}}"/>
                <input type="hidden" id="{{$plan->package_name}}_package_y" value="{$value_yearly}}"/>
							</div>
						</header>
						<div class="pricing-body">
							<ul class="list-group ">
							<li>    <div class="input-groups">
  <input type="button" value="-" class="button-minus" data-field="quantity">
  <input type="number" step="1" max="" value="1" name="quantity" id="quantity_{{$plan->package_name}}_y" class="quantity-field">
  <input type="button" value="+" class="button-plus" data-field="quantity">
</div>
</li>	

<?php  
$module = explode(',',$plan->module_name);

?>
@foreach($module as $modulename)
{!!$modulename!!}

@endforeach
	<!-- <li><em class="green">&#10003;</em> Employee Management</li>
								<li><em class="green">&#10003;</em> Attendance Management</li>
								<li><em class="green">&#10003;</em> Miss punch Management</li>
								<li><em class="green">&#10003;</em> Outdoor Managemnent</li>
								<li><em class="green">&#10003;</em> Leave Managemnent</li>
								<li><em class="red">&#10005;</em> Payroll Managemnent</li>
								<li><em class="green">&#10003;</em> Notice Managemnent</li>
								<li><em class="red">&#10005;</em> Policy Managemnent</li>
								<li><em class="green">&#10003;</em> Reports</li> -->
							</ul>
						</div>
						<footer class="pricing-footer">
            @if($sub_id!="")
							<a class="select" id="{{$plan->package_name}}_y" onclick="orderId_genreate('{{$plan->package_name}}_y','{{$plan->package_name}}')">Select</a>
              @else 
              <a class="select pricing"  >Sign Up/Login</a>
              @endif
						</footer>
					</li>
				</ul>
			</li>
      @endforeach
		</ul>
	</div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/modernizr/2.8.3/modernizr.min.js"></script>.

    <script>
        $(document).ready(function($){
	//hide the subtle gradient layer (.pricing-list > li::after) when pricing table has been scrolled to the end (mobile version only)
	checkScrolling($('.pricing-body'));
	$(window).on('resize', function(){
		window.requestAnimationFrame(function(){checkScrolling($('.pricing-body'))});
	});
	$('.pricing-body').on('scroll', function(){ 
		var selected = $(this);
		window.requestAnimationFrame(function(){checkScrolling(selected)});
	});

	function checkScrolling(tables){
		tables.each(function(){
			var table= $(this),
				totalTableWidth = parseInt(table.children('.pricing-features').width()),
		 		tableViewport = parseInt(table.width());
			if( table.scrollLeft() >= totalTableWidth - tableViewport -1 ) {
				table.parent('li').addClass('is-ended');
			} else {
				table.parent('li').removeClass('is-ended');
			}
		});
	}

	//switch from monthly to annual pricing tables
	bouncy_filter($('.pricing-container'));

	function bouncy_filter(container) {
		container.each(function(){
			var pricing_table = $(this);
			var filter_list_container = pricing_table.children('.pricing-switcher'),
				filter_radios = filter_list_container.find('input[type="radio"]'),
				pricing_table_wrapper = pricing_table.find('.pricing-wrapper');

			//store pricing table items
			var table_elements = {};
			filter_radios.each(function(){
				var filter_type = $(this).val();
				table_elements[filter_type] = pricing_table_wrapper.find('li[data-type="'+filter_type+'"]');
			});

			//detect input change event
			filter_radios.on('change', function(event){
				event.preventDefault();
				//detect which radio input item was checked
				var selected_filter = $(event.target).val();

				//give higher z-index to the pricing table items selected by the radio input
				show_selected_items(table_elements[selected_filter]);

				//rotate each pricing-wrapper 
				//at the end of the animation hide the not-selected pricing tables and rotate back the .pricing-wrapper
				
				if( !Modernizr.cssanimations ) {
					hide_not_selected_items(table_elements, selected_filter);
					pricing_table_wrapper.removeClass('is-switched');
				} else {
					pricing_table_wrapper.addClass('is-switched').eq(0).one('webkitAnimationEnd oanimationend msAnimationEnd animationend', function() {		
						hide_not_selected_items(table_elements, selected_filter);
						pricing_table_wrapper.removeClass('is-switched');
						//change rotation direction if .pricing-list has the .bounce-invert class
						if(pricing_table.find('.pricing-list').hasClass('bounce-invert')) pricing_table_wrapper.toggleClass('reverse-animation');
					});
				}
			});
		});
	}
	function show_selected_items(selected_elements) {
		selected_elements.addClass('is-selected');
	}

	function hide_not_selected_items(table_containers, filter) {
		$.each(table_containers, function(key, value){
	  		if ( key != filter ) {	
				$(this).removeClass('is-visible is-selected').addClass('is-hidden');

			} else {
				$(this).addClass('is-visible').removeClass('is-hidden is-selected');
			}
		});
	}
});
function incrementValue(e) {
  e.preventDefault();
  var fieldName = $(e.target).data('field');
  var parent = $(e.target).closest('div');
  var currentVal = parseInt(parent.find('input[name=' + fieldName + ']').val(), 10);

  if (!isNaN(currentVal)) {
    parent.find('input[name=' + fieldName + ']').val(currentVal + 1);
  } else {
    parent.find('input[name=' + fieldName + ']').val(0);
  }
  
}

function decrementValue(e) {
  e.preventDefault();
  var fieldName = $(e.target).data('field');
  var parent = $(e.target).closest('div');
  var currentVal = parseInt(parent.find('input[name=' + fieldName + ']').val(), 10);

  if (!isNaN(currentVal) && currentVal > 0) {
    parent.find('input[name=' + fieldName + ']').val(currentVal - 1);
  } else {
    parent.find('input[name=' + fieldName + ']').val(0);
  }
 

}

$('.input-groups').on('click', '.button-plus', function(e) {
  incrementValue(e);
});

$('.input-groups').on('click', '.button-minus', function(e) {
  decrementValue(e);
});

        </script>
@endsection