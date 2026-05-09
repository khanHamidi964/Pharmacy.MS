
<?php


$logo_name = App\Models\LogoName::get()->first();


?>

<!DOCTYPE html>
<html lang="en">

<head>




	<!-- Required meta tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<title><?php echo e(!empty($app_title) ? $app_title : ''); ?> - <?php echo e($logo_name->name); ?></title>
	<!-- plugins:css -->
	<link rel="stylesheet" href="<?php echo e(asset('assets/css/select2.css')); ?>">
	<link rel="stylesheet" href="<?php echo e(asset('assets/vendors/mdi/css/materialdesignicons.min.css')); ?>">
	<link rel="stylesheet" href="<?php echo e(asset('assets/vendors/css/vendor.bundle.base.css')); ?>">
	<!-- endinject -->
	<!-- Plugin css for this page -->
	<link rel="stylesheet" href="<?php echo e(asset('assets/vendors/jvectormap/jquery-jvectormap.css')); ?>">
	<link rel="stylesheet" href="<?php echo e(asset('assets/vendors/flag-icon-css/css/flag-icon.min.css')); ?>">
	<link rel="stylesheet" href="<?php echo e(asset('assets/vendors/owl-carousel-2/owl.carousel.min.css')); ?>">
	<link rel="stylesheet" href="<?php echo e(asset('assets/vendors/owl-carousel-2/owl.theme.default.min.css')); ?>">
	<!-- End plugin css for this page -->
	<!-- inject:css -->
	<!-- endinject -->
	<!-- Layout styles -->
	<link rel="stylesheet" href="<?php echo e(asset('assets/css/style.css')); ?>">
	<!-- End layout styles -->
	<link rel="shortcut icon" href="<?php echo e(asset('storage/logo/' . $logo_name->logo )); ?>" />
</head>

<body>
	<div class="container-scroller">
		<!-- partial:partials/_sidebar.html -->
		<nav class="sidebar sidebar-offcanvas" id="sidebar">
			<div class="sidebar-brand-wrapper d-none d-lg-flex align-items-center justify-content-center fixed-top">
				<a class="sidebar-brand brand-logo text-white" href="<?php echo e(route('admin.dashboard')); ?>"> <?php echo e($logo_name->name); ?></a>
				<a class="sidebar-brand brand-logo-mini text-white" href="<?php echo e(route('admin.dashboard')); ?>"><?php echo e($logo_name->name); ?></a>
			</div>
			<ul class="nav">
				<li class="nav-item profile">
					<div class="profile-desc">
						<div class="profile-pic">
							<div class="count-indicator">
								<img class="img-xs rounded-circle " src="<?php echo e(asset('storage/profile/' . Auth::user()->profile)); ?>" alt="">
								<span class="count bg-success"></span>
							</div>
							<div class="profile-name">
								<h5 class="mb-0 font-weight-normal"><?php echo e(Auth::user()->name); ?></h5>
								<span>Admin</span>
							</div>
						</div>
						<a href="#" id="profile-dropdown" data-toggle="dropdown"><i class="mdi mdi-dots-vertical"></i></a>
						<div class="dropdown-menu dropdown-menu-right sidebar-dropdown preview-list"
							aria-labelledby="profile-dropdown">
							<a href="<?php echo e(route('admin.myaccount')); ?>" class="dropdown-item preview-item">
								<div class="preview-thumbnail">
									<div class="preview-icon bg-dark rounded-circle">
										<i class="mdi mdi-settings text-primary"></i>
									</div>
								</div>
								<div class="preview-item-content">
									<p class="preview-subject ellipsis mb-1 text-small">Account settings</p>
								</div>
							</a>
							<div class="dropdown-divider"></div>
							<a href="<?php echo e(route('admin.myaccount')); ?>" class="dropdown-item preview-item">
								<div class="preview-thumbnail">
									<div class="preview-icon bg-dark rounded-circle">
										<i class="mdi mdi-onepassword  text-info"></i>
									</div>
								</div>
								<div class="preview-item-content">
									<p class="preview-subject ellipsis mb-1 text-small">Change Password</p>
								</div>
							</a>
						
						</div>
					</div>
				</li>
				<li class="nav-item nav-category">
					<span class="nav-link">Navigation</span>
				</li>
				<li class="nav-item menu-items">
					<a class="nav-link" href="<?php echo e(route('admin.dashboard')); ?>">
						<span class="menu-icon">
							<i class="mdi mdi-speedometer"></i>
						</span>
						<span class="menu-title">Dashboard</span>
					</a>
				</li>
				<li class="nav-item menu-items">
					<a class="nav-link" href="<?php echo e(route('admin.customers')); ?>">
						<span class="menu-icon">
							<i class="mdi mdi-account-multiple"></i>
						</span>
						<span class="menu-title">Customers</span>
					</a>
				</li>
				<li class="nav-item menu-items">
					<a class="nav-link" href="<?php echo e(route('admin.medicines')); ?>">
						<span class="menu-icon">
							<i class="mdi mdi-medium"></i>
						</span>
						<span class="menu-title">Medicines</span>
					</a>
				</li>
				<li class="nav-item menu-items">
					<a class="nav-link" href="<?php echo e(route('admin.medicines.stock.list')); ?>">
						<span class="menu-icon">
							<i class="mdi mdi-shopping"></i>
						</span>
						<span class="menu-title">Medicines Stock</span>
					</a>
				</li>
				<li class="nav-item menu-items">
					<a class="nav-link" href="<?php echo e(route('admin.suppliers')); ?>">
						<span class="menu-icon">
							<i class="mdi mdi-account-multiple"></i>
						</span>
						<span class="menu-title">Suppliers</span>
					</a>
				</li>
				<li class="nav-item menu-items">
					<a class="nav-link" href="<?php echo e(route('admin.invoices')); ?>">
						<span class="menu-icon">
							<i class="mdi mdi-book-plus"></i>
						</span>
						<span class="menu-title">Invoices</span>
					</a>
				</li>

				<li class="nav-item menu-items">
					<a class="nav-link" href="<?php echo e(route('admin.purchases')); ?>">
						<span class="menu-icon">
							<i class="mdi mdi-currency-eur"></i>
						</span>
						<span class="menu-title">Purchases</span>
					</a>
				</li>
					<li class="nav-item menu-items">
					<a class="nav-link" href="<?php echo e(route('admin.logo.name')); ?>">
						<span class="menu-icon">
							<i class="mdi mdi-emoticon-cool"></i>
						</span>
						<span class="menu-title">Website Logo & name </span>
					</a>
				</li>
					<li class="nav-item menu-items">
					<a class="nav-link" href="<?php echo e(route('admin.myaccount')); ?>">
						<span class="menu-icon">
							<i class="mdi mdi-account-check"></i>
						</span>
						<span class="menu-title">My Account</span>
					</a>
				</li>
			
			</ul>
		</nav>
		<!-- partial -->
		<div class="container-fluid page-body-wrapper">
			<!-- partial:partials/_navbar.html -->
			<nav class="navbar p-0 fixed-top d-flex flex-row">
				<div class="navbar-brand-wrapper d-flex d-lg-none align-items-center justify-content-center">
					<a class="navbar-brand brand-logo-mini text-white" href="<?php echo e(route('admin.dashboard')); ?>">P.M.S</a>
				</div>
				<div class="navbar-menu-wrapper flex-grow d-flex align-items-stretch">
					<button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
						<span class="mdi mdi-menu"></span>
					</button>
				
					<ul class="navbar-nav navbar-nav-right">
						
						<li class="nav-item dropdown">
							<a class="nav-link" id="profileDropdown" href="#" data-toggle="dropdown">
								<div class="navbar-profile">
									<img class="img-xs rounded-circle" src="<?php echo e(asset('storage/profile/' . Auth::user()->profile)); ?>" alt="">
									<p class="mb-0 d-none d-sm-block navbar-profile-name"><?php echo e(Auth::user()->name); ?></p>
									<i class="mdi mdi-menu-down d-none d-sm-block"></i>
								</div>
							</a>
							<div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list"
								aria-labelledby="profileDropdown">
								<h6 class="p-3 mb-0">Profile</h6>
								<div class="dropdown-divider"></div>
								<a class="dropdown-item preview-item" href="<?php echo e(route('admin.myaccount')); ?>">
									<div class="preview-thumbnail">
										<div class="preview-icon bg-dark rounded-circle">
											<i class="mdi mdi-settings text-success"></i>
										</div>
									</div>
									<div class="preview-item-content">
										<p class="preview-subject mb-1">Settings</p>
									</div>
								</a>
								<div class="dropdown-divider"></div>
								<a class="dropdown-item preview-item">
									<div class="preview-thumbnail">
										<div class="preview-icon bg-dark rounded-circle">
											<i class="mdi mdi-logout text-danger"></i>
										</div>
									</div>
									<div class="preview-item-content">

										<form action="<?php echo e(route('logout')); ?>" method="post">
											<?php echo csrf_field(); ?>
											<button type="submit" class="preview-subject mb-1 p-2 bg-none border-0 text-white"
												style="background-color: rgba(59, 59, 59, 0)">Log
												out</button>
										</form>
									</div>
								</a>
								<div class="dropdown-divider"></div>
								
							</div>
						</li>
					</ul>
					<button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button"
						data-toggle="offcanvas">
						<span class="mdi mdi-format-line-spacing"></span>
					</button>
				</div>
			</nav>

			<div class="main-panel">
				<?php echo $__env->yieldContent('content'); ?>

				<!-- main-panel ends -->
				<footer class="footer bg-dark">
					<div class="d-sm-flex justify-content-center justify-content-sm-between">
						<span class="text-muted d-block text-center text-sm-left d-sm-inline-block">Copyright ©
							created by <i class="mdi mdi-heart text-danger mt-2 fs-1"></i> Khan Hamidi </span>
						<span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center">
							created at @2026
						</span>
					</div>
				</footer>
			</div>
			<!-- page-body-wrapper ends -->
		</div>
		<!-- container-scroller -->
		<!-- plugins:js -->
		<script src="<?php echo e(asset('assets/vendors/js/vendor.bundle.base.js')); ?>"></script>
		<!-- endinject -->
		<!-- Plugin js for this page -->
		<script src="<?php echo e(asset('assets/vendors/chart.js/Chart.min.js')); ?>"></script>
		<script src="<?php echo e(asset('assets/vendors/progressbar.js/progressbar.min.js')); ?>"></script>
		<script src="<?php echo e(asset('assets/vendors/jvectormap/jquery-jvectormap.min.js')); ?>"></script>
		<script src="<?php echo e(asset('assets/vendors/jvectormap/jquery-jvectormap-world-mill-en.js')); ?>"></script>
		<script src="<?php echo e(asset('assets/vendors/owl-carousel-2/owl.carousel.min.js')); ?>"></script>
		<!-- End plugin js for this page -->
		<!-- inject:js -->
		<script src="<?php echo e(asset('assets/js/off-canvas.js')); ?>"></script>
		<script src="<?php echo e(asset('assets/js/hoverable-collapse.js')); ?>"></script>
		<script src="<?php echo e(asset('assets/js/misc.js')); ?>"></script>
		<script src="<?php echo e(asset('assets/js/settings.js')); ?>"></script>
		<script src="<?php echo e(asset('assets/js/todolist.js')); ?>"></script>
		<!-- endinject -->
		<!-- Custom js for this page -->
		<script src="<?php echo e(asset('assets/js/dashboard.js')); ?>"></script>
		<!-- End custom js for this page -->

		
		<script src="<?php echo e(asset('assets/js/sweet.js')); ?>"></script>

		<script src="<?php echo e(asset('assets/js/select2_right.js')); ?>"></script>



		<?php echo $__env->yieldPushContent('scripts'); ?>
</body>

</html><?php /**PATH D:\Laravel related\laravel parmicy project\resources\views/admin/layouts/app.blade.php ENDPATH**/ ?>