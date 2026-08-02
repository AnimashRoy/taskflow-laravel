<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="TaskFlow – Your personal productivity command center.">
	<title>@yield('title', 'TaskFlow')</title>

	<!-- Google Fonts -->
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

	<!-- Bootstrap CSS -->
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
	<!-- Bootstrap Icons -->
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

	<style>
		/* ══════════════════════════════════════════════════
		   1. CUSTOM PROPERTIES & BOOTSTRAP OVERRIDES
		══════════════════════════════════════════════════ */
		:root {
			--violet:        #7c3aed;
			--violet-light:  #a78bfa;
			--indigo:        #4f46e5;
			--cyan:          #06b6d4;
			--emerald:       #10b981;
			--amber:         #f59e0b;
			--rose:          #f43f5e;
			--body-bg:       #07070f;
			--sidebar-bg:    rgba(14, 14, 22, 0.90);
			--glass-bg:      rgba(255, 255, 255, 0.04);
			--glass-border:  rgba(255, 255, 255, 0.08);
			--glass-hover:   rgba(255, 255, 255, 0.07);
			--text-primary:  #f1f5f9;
			--text-secondary:#94a3b8;
			--radius-card:   18px;
			--transition:    all 0.28s cubic-bezier(0.4, 0, 0.2, 1);
		}

		/* Override Bootstrap primary → violet */
		[data-bs-theme="dark"] {
			--bs-primary:               var(--violet);
			--bs-primary-rgb:           124, 58, 237;
			--bs-primary-text-emphasis: #c4b5fd;
			--bs-primary-bg-subtle:     rgba(124, 58, 237, 0.14);
			--bs-primary-border-subtle: rgba(124, 58, 237, 0.30);
			--bs-body-bg:               var(--body-bg);
			--bs-body-font-family:      'Inter', system-ui, sans-serif;
		}

		.btn-primary {
			--bs-btn-bg:                  var(--violet);
			--bs-btn-border-color:        var(--violet);
			--bs-btn-hover-bg:            #6d28d9;
			--bs-btn-hover-border-color:  #6d28d9;
			--bs-btn-active-bg:           #5b21b6;
			--bs-btn-focus-shadow-rgb:    124, 58, 237;
		}
		.btn-outline-primary {
			--bs-btn-color:               var(--violet-light);
			--bs-btn-border-color:        var(--violet);
			--bs-btn-hover-bg:            rgba(124, 58, 237, 0.15);
			--bs-btn-hover-border-color:  var(--violet-light);
			--bs-btn-hover-color:         var(--violet-light);
			--bs-btn-active-bg:           rgba(124, 58, 237, 0.25);
		}
		.text-primary     { color: var(--violet-light) !important; }
		.bg-primary       { background-color: var(--violet) !important; }
		.border-primary   { border-color: var(--violet) !important; }

		/* ══════════════════════════════════════════════════
		   2. GLOBAL BASE
		══════════════════════════════════════════════════ */
		*, *::before, *::after { box-sizing: border-box; }

		html { scroll-behavior: smooth; }

		body {
			font-family: 'Inter', system-ui, sans-serif;
			background-color: var(--body-bg);
			color: var(--text-primary);
			min-height: 100vh;
			overflow-x: hidden;
			position: relative;
		}

		/* Animated background blobs */
		body::before {
			content: '';
			position: fixed;
			inset: 0;
			background:
				radial-gradient(ellipse 80% 60% at 15% 10%, rgba(124,58,237,0.13) 0%, transparent 55%),
				radial-gradient(ellipse 60% 50% at 85% 85%, rgba(6,182,212,0.08) 0%, transparent 55%),
				radial-gradient(ellipse 40% 40% at 50% 50%, rgba(79,70,229,0.05) 0%, transparent 65%);
			pointer-events: none;
			z-index: 0;
		}

		/* Custom scrollbar */
		::-webkit-scrollbar              { width: 5px; }
		::-webkit-scrollbar-track        { background: transparent; }
		::-webkit-scrollbar-thumb        { background: rgba(255,255,255,0.10); border-radius: 4px; }
		::-webkit-scrollbar-thumb:hover  { background: rgba(255,255,255,0.20); }

		/* ══════════════════════════════════════════════════
		   3. LAYOUT SHELL
		══════════════════════════════════════════════════ */
		.app-shell {
			display: flex;
			min-height: 100vh;
			position: relative;
			z-index: 1;
		}

		/* ══════════════════════════════════════════════════
		   4. SIDEBAR
		══════════════════════════════════════════════════ */
		.sidebar {
			width: 250px;
			flex-shrink: 0;
			background: var(--sidebar-bg);
			backdrop-filter: blur(24px);
			-webkit-backdrop-filter: blur(24px);
			border-right: 1px solid var(--glass-border);
			display: flex;
			flex-direction: column;
			position: sticky;
			top: 0;
			height: 100vh;
			overflow-y: auto;
			transition: var(--transition);
		}

		.sidebar-brand {
			padding: 1.5rem 1.25rem 1.25rem;
			border-bottom: 1px solid var(--glass-border);
		}

		.brand-logo {
			width: 40px;
			height: 40px;
			background: linear-gradient(135deg, var(--violet), var(--indigo));
			border-radius: 12px;
			display: flex;
			align-items: center;
			justify-content: center;
			font-size: 1.1rem;
			color: white;
			box-shadow: 0 4px 18px rgba(124,58,237,0.45);
			flex-shrink: 0;
		}

		.brand-name {
			font-size: 1.1rem;
			font-weight: 800;
			background: linear-gradient(135deg, #c4b5fd, #818cf8, #67e8f9);
			-webkit-background-clip: text;
			-webkit-text-fill-color: transparent;
			background-clip: text;
			letter-spacing: -0.3px;
		}

		.brand-tagline {
			font-size: 0.62rem;
			font-weight: 600;
			letter-spacing: 0.12em;
			text-transform: uppercase;
			color: var(--text-secondary);
		}

		.sidebar-nav { padding: 1rem 0.75rem; flex-grow: 1; }

		.sidebar-section-label {
			font-size: 0.62rem;
			font-weight: 700;
			text-transform: uppercase;
			letter-spacing: 0.12em;
			color: var(--text-secondary);
			padding: 0.5rem 0.75rem;
			margin-top: 0.5rem;
		}

		.sidebar-link {
			display: flex;
			align-items: center;
			gap: 10px;
			padding: 10px 14px;
			border-radius: 12px;
			text-decoration: none;
			color: var(--text-secondary);
			font-size: 0.875rem;
			font-weight: 500;
			transition: var(--transition);
			margin-bottom: 2px;
		}

		.sidebar-link:hover {
			background: var(--glass-hover);
			color: var(--text-primary);
		}

		.sidebar-link.active {
			background: rgba(124,58,237,0.15);
			color: var(--violet-light);
			font-weight: 600;
		}

		.sidebar-link .icon {
			width: 32px;
			height: 32px;
			border-radius: 9px;
			display: flex;
			align-items: center;
			justify-content: center;
			font-size: 0.9rem;
			flex-shrink: 0;
			transition: var(--transition);
		}

		.sidebar-link.active .icon {
			background: rgba(124,58,237,0.25);
			color: var(--violet-light);
		}

		.sidebar-link:hover .icon {
			background: var(--glass-hover);
		}

		.sidebar-footer {
			padding: 1rem 1.25rem;
			border-top: 1px solid var(--glass-border);
		}

		/* ══════════════════════════════════════════════════
		   5. MOBILE TOPBAR
		══════════════════════════════════════════════════ */
		.mobile-topbar {
			background: rgba(7, 7, 15, 0.85);
			backdrop-filter: blur(20px);
			-webkit-backdrop-filter: blur(20px);
			border-bottom: 1px solid var(--glass-border);
			padding: 0.875rem 1.25rem;
			display: flex;
			align-items: center;
			justify-content: space-between;
			position: sticky;
			top: 0;
			z-index: 999;
		}

		/* ══════════════════════════════════════════════════
		   6. GLASS CARDS & COMPONENTS
		══════════════════════════════════════════════════ */
		.glass-card {
			background: var(--glass-bg);
			backdrop-filter: blur(16px);
			-webkit-backdrop-filter: blur(16px);
			border: 1px solid var(--glass-border);
			border-radius: var(--radius-card);
			transition: var(--transition);
		}

		.glass-card:hover {
			border-color: rgba(124,58,237,0.25);
			box-shadow: 0 8px 32px rgba(0,0,0,0.25), 0 0 0 1px rgba(124,58,237,0.1);
		}

		/* Stat bento cards */
		.stat-card {
			background: var(--glass-bg);
			border: 1px solid var(--glass-border);
			border-radius: var(--radius-card);
			padding: 1.25rem;
			transition: var(--transition);
			position: relative;
			overflow: hidden;
		}

		.stat-card::before {
			content: '';
			position: absolute;
			inset: 0;
			border-radius: var(--radius-card);
			opacity: 0;
			transition: var(--transition);
		}

		.stat-card:hover { transform: translateY(-3px); }
		.stat-card:hover::before { opacity: 1; }

		.stat-card.violet::before { background: rgba(124,58,237,0.06); }
		.stat-card.green::before  { background: rgba(16,185,129,0.06); }
		.stat-card.amber::before  { background: rgba(245,158,11,0.06); }

		.stat-icon {
			width: 50px;
			height: 50px;
			border-radius: 14px;
			display: flex;
			align-items: center;
			justify-content: center;
			font-size: 1.3rem;
			flex-shrink: 0;
		}

		.stat-icon.violet { background: rgba(124,58,237,0.15); color: var(--violet-light); }
		.stat-icon.green  { background: rgba(16,185,129,0.15); color: #34d399; }
		.stat-icon.amber  { background: rgba(245,158,11,0.15);  color: #fbbf24; }

		.stat-number {
			font-size: 2.25rem;
			font-weight: 900;
			line-height: 1;
			letter-spacing: -1px;
		}

		.stat-label {
			font-size: 0.78rem;
			font-weight: 500;
			color: var(--text-secondary);
			margin-top: 4px;
		}

		/* Task list items */
		.task-item {
			padding: 1rem 1.25rem;
			border-bottom: 1px solid var(--glass-border);
			transition: var(--transition);
			position: relative;
		}

		.task-item:last-child { border-bottom: none; }

		.task-item::before {
			content: '';
			position: absolute;
			left: 0;
			top: 0;
			bottom: 0;
			width: 3px;
			border-radius: 0 3px 3px 0;
			background: linear-gradient(to bottom, var(--violet), var(--indigo));
			transform: scaleY(0);
			transition: var(--transition);
		}

		.task-item:hover {
			background: rgba(124,58,237,0.04);
		}

		.task-item:hover::before { transform: scaleY(1); }

		.task-item.done { opacity: 0.65; }

		.task-check-icon {
			width: 34px;
			height: 34px;
			border-radius: 50%;
			display: flex;
			align-items: center;
			justify-content: center;
			font-size: 0.95rem;
			flex-shrink: 0;
			transition: var(--transition);
		}

		.task-check-icon.pending {
			background: rgba(245,158,11,0.12);
			color: #fbbf24;
			border: 1.5px solid rgba(245,158,11,0.3);
		}

		.task-check-icon.done-icon {
			background: rgba(16,185,129,0.12);
			color: #34d399;
			border: 1.5px solid rgba(16,185,129,0.3);
		}

		/* ══════════════════════════════════════════════════
		   7. BUTTONS
		══════════════════════════════════════════════════ */
		.btn-glow {
			background: linear-gradient(135deg, var(--violet), var(--indigo));
			color: white;
			border: none;
			box-shadow: 0 4px 20px rgba(124,58,237,0.40);
			transition: var(--transition);
			font-weight: 600;
		}

		.btn-glow:hover {
			box-shadow: 0 6px 30px rgba(124,58,237,0.60);
			transform: translateY(-2px);
			color: white;
		}

		.btn-glow:active { transform: translateY(0); }

		.btn-glass {
			background: var(--glass-bg);
			border: 1px solid var(--glass-border);
			color: var(--text-secondary);
			transition: var(--transition);
			font-weight: 500;
		}

		.btn-glass:hover {
			background: var(--glass-hover);
			color: var(--text-primary);
			border-color: rgba(255,255,255,0.14);
		}

		/* ══════════════════════════════════════════════════
		   8. FORM INPUTS
		══════════════════════════════════════════════════ */
		.form-control, .form-select {
			background: rgba(255,255,255,0.04) !important;
			border-color: var(--glass-border) !important;
			color: var(--text-primary) !important;
			border-radius: 12px !important;
			padding: 0.875rem 1rem !important;
			transition: var(--transition) !important;
		}

		.form-control::placeholder { color: var(--text-secondary) !important; }

		.form-control:focus, .form-select:focus {
			background: rgba(124,58,237,0.07) !important;
			border-color: var(--violet) !important;
			box-shadow: 0 0 0 3px rgba(124,58,237,0.18) !important;
			color: var(--text-primary) !important;
		}

		.form-label-custom {
			font-size: 0.72rem;
			font-weight: 700;
			text-transform: uppercase;
			letter-spacing: 0.1em;
			color: var(--text-secondary);
			margin-bottom: 0.6rem;
		}

		/* ══════════════════════════════════════════════════
		   9. BADGES & PILLS
		══════════════════════════════════════════════════ */
		.status-pill {
			display: inline-flex;
			align-items: center;
			gap: 5px;
			padding: 4px 12px;
			border-radius: 20px;
			font-size: 0.72rem;
			font-weight: 600;
		}

		.status-pill.done    { background: rgba(16,185,129,0.12); color: #34d399; border: 1px solid rgba(16,185,129,0.25); }
		.status-pill.pending { background: rgba(245,158,11,0.12);  color: #fbbf24; border: 1px solid rgba(245,158,11,0.25); }
		.status-pill.violet  { background: rgba(124,58,237,0.12);  color: var(--violet-light); border: 1px solid rgba(124,58,237,0.25); }

		/* ══════════════════════════════════════════════════
		   10. TYPOGRAPHY HELPERS
		══════════════════════════════════════════════════ */
		.gradient-text {
			background: linear-gradient(135deg, #c4b5fd 0%, #818cf8 50%, #67e8f9 100%);
			-webkit-background-clip: text;
			-webkit-text-fill-color: transparent;
			background-clip: text;
		}

		.page-eyebrow {
			font-size: 0.72rem;
			font-weight: 700;
			text-transform: uppercase;
			letter-spacing: 0.12em;
			color: var(--violet-light);
		}

		.section-eyebrow {
			font-size: 0.65rem;
			font-weight: 700;
			text-transform: uppercase;
			letter-spacing: 0.10em;
			color: var(--text-secondary);
		}

		/* ══════════════════════════════════════════════════
		   11. PROGRESS BAR
		══════════════════════════════════════════════════ */
		.progress {
			background: rgba(255,255,255,0.06) !important;
			border-radius: 10px !important;
			overflow: hidden;
		}

		.progress-bar-violet {
			background: linear-gradient(90deg, var(--violet), var(--indigo));
			border-radius: 10px;
			transition: width 0.8s cubic-bezier(0.4, 0, 0.2, 1);
		}

		/* ══════════════════════════════════════════════════
		   12. DETAIL VIEW
		══════════════════════════════════════════════════ */
		.detail-block {
			background: rgba(255,255,255,0.03);
			border: 1px solid var(--glass-border);
			border-radius: 14px;
			padding: 1.25rem;
			line-height: 1.75;
		}

		.accent-bar {
			height: 3px;
			border-radius: 3px;
			background: linear-gradient(90deg, var(--violet), var(--indigo), var(--cyan));
		}

		.accent-bar.success  { background: linear-gradient(90deg, var(--emerald), #34d399); }
		.accent-bar.warning  { background: linear-gradient(90deg, var(--amber), #fbbf24); }

		/* ══════════════════════════════════════════════════
		   13. ANIMATIONS
		══════════════════════════════════════════════════ */
		@keyframes fadeSlideUp {
			from { opacity: 0; transform: translateY(22px); }
			to   { opacity: 1; transform: translateY(0); }
		}

		@keyframes fadeIn {
			from { opacity: 0; }
			to   { opacity: 1; }
		}

		.anim-1 { animation: fadeSlideUp 0.45s ease both; }
		.anim-2 { animation: fadeSlideUp 0.45s 0.1s ease both; }
		.anim-3 { animation: fadeSlideUp 0.45s 0.2s ease both; }
		.anim-4 { animation: fadeSlideUp 0.45s 0.3s ease both; }

		/* ══════════════════════════════════════════════════
		   14. EMPTY STATE
		══════════════════════════════════════════════════ */
		.empty-state {
			text-align: center;
			padding: 4rem 2rem;
		}

		/* ══════════════════════════════════════════════════
		   15. RESPONSIVE
		══════════════════════════════════════════════════ */
		@media (max-width: 991.98px) {
			.sidebar { display: none !important; }
		}

		.main-content {
			flex: 1;
			min-width: 0;
			display: flex;
			flex-direction: column;
		}

		.page-content { flex: 1; padding: 2.5rem 2rem; }

		@media (max-width: 767px) {
			.page-content { padding: 1.5rem 1.25rem; }
		}
	</style>
</head>
<body>

<div class="app-shell">

	{{-- ══════════ SIDEBAR ══════════ --}}
	<aside class="sidebar">

		{{-- Brand --}}
		<div class="sidebar-brand">
			<div class="d-flex align-items-center gap-2 mb-1">
				<div class="brand-logo">
					<i class="bi bi-check2-all"></i>
				</div>
				<div>
					<div class="brand-name">TaskFlow</div>
					<div class="brand-tagline">Productivity Suite</div>
				</div>
			</div>
		</div>

		{{-- Navigation --}}
		<nav class="sidebar-nav">
			<div class="sidebar-section-label">Workspace</div>

			<a href="{{ route('todos.index') }}" class="sidebar-link {{ request()->routeIs('todos.index') ? 'active' : '' }}">
				<span class="icon"><i class="bi bi-grid-1x2-fill"></i></span>
				Dashboard
			</a>

			<a href="{{ route('todos.create') }}" class="sidebar-link {{ request()->routeIs('todos.create') ? 'active' : '' }}">
				<span class="icon"><i class="bi bi-plus-circle-fill"></i></span>
				New Task
			</a>

			<div class="sidebar-section-label mt-3">Status</div>

			<div class="px-2 py-1">
				<div class="d-flex align-items-center gap-2 mb-2">
					<span class="rounded-circle bg-success" style="width:7px;height:7px;display:inline-block;box-shadow:0 0 6px rgba(16,185,129,0.6);"></span>
					<span class="text-secondary" style="font-size:0.78rem;">Completed</span>
				</div>
				<div class="d-flex align-items-center gap-2">
					<span class="rounded-circle bg-warning" style="width:7px;height:7px;display:inline-block;box-shadow:0 0 6px rgba(245,158,11,0.6);"></span>
					<span class="text-secondary" style="font-size:0.78rem;">Pending</span>
				</div>
			</div>
		</nav>

		{{-- Sidebar Footer --}}
		<div class="sidebar-footer">
			<div class="d-flex align-items-center gap-2">
				<span class="rounded-circle bg-success" style="width:7px;height:7px;box-shadow:0 0 6px rgba(16,185,129,0.6);"></span>
				<small class="text-secondary">System Online</small>
			</div>
		</div>
	</aside>

	{{-- ══════════ MAIN AREA ══════════ --}}
	<div class="main-content">

		{{-- Mobile Topbar --}}
		<div class="mobile-topbar d-lg-none">
			<div class="d-flex align-items-center gap-2">
				<div class="brand-logo" style="width:34px;height:34px;border-radius:10px;font-size:0.9rem;">
					<i class="bi bi-check2-all"></i>
				</div>
				<span class="brand-name" style="font-size:1rem;">TaskFlow</span>
			</div>
			<div class="d-flex gap-2">
				<a href="{{ route('todos.index') }}" class="btn btn-glass btn-sm rounded-3 px-3">
					<i class="bi bi-grid-1x2"></i>
				</a>
				<a href="{{ route('todos.create') }}" class="btn btn-glow btn-sm rounded-3 px-3">
					<i class="bi bi-plus-lg me-1"></i>New
				</a>
			</div>
		</div>

		{{-- Page Content --}}
		<main class="page-content">
			@yield('content')
		</main>
	</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>