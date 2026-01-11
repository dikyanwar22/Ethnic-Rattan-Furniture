<?php
$db = new Illuminate\Support\Facades\DB;
$request = app('request');
?>
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">Dashboard</h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li><a href="#"><i class="fa fa-home"></i> <?= str_replace('_', ' ', $request->segment(1)); ?></a></li>
          <li><a href="#"><?= str_replace('_', ' ', $request->segment(2)); ?></a></li>
          <?php if($request->segment(3) != '') : ?>
          <li class="active"><?= str_replace('_', ' ', $request->segment(3)); ?></li>
          <?php endif; ?>
        </ol>
      </div><!-- /.col -->
    </div><!-- /.row -->
  </div><!-- /.container-fluid -->
</div>
