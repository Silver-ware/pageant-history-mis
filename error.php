<?php if(count($errors) > 0): ?>
	<div class="error">
		<?php foreach ($errors as $error): ?>
			<p> <?php echo $error; ?></p>
		<?php endforeach ?>
	</div>
<?php endif ?>
<style type="text/css">
input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
  -webkit-appearance: none;
  margin: 0;
}
input[type=number] {
  -moz-appearance: textfield;
}
.error
{
	width: 100%;
	margin: 0px auto;
	padding:15px;
	border:1px solid #a94442;
	color: #a94442;
	background: #f2dede;
	border-radius: 5px;
	text-align: left;
}
</style>