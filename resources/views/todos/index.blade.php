@extends('layouts.app')

@section('title', 'TaskFlow – Dashboard')

@section('content')

{{-- ─── PAGE HEADER ─── --}}
<div class="d-flex align-items-start justify-content-between flex-wrap gap-3 mb-4 anim-1">
	<div>
		<p class="page-eyebrow mb-1">
			<i class="bi bi-calendar3 me-1"></i>{{ now()->format('l, F j') }}
		</p>
		<h1 class="fw-black mb-1 gradient-text" style="font-size: 2.25rem; letter-spacing: -1px;">
			My Tasks
		</h1>
		<p class="text-secondary mb-0" style="font-size: 0.9rem;">
			@if($todos->where('completed', false)->count() > 0)
				You have
				<span class="fw-semibold" style="color:#fbbf24;">
					{{ $todos->where('completed', false)->count() }} pending
				</span>
				task(s) right now.
			@else
				🎉 All caught up! Amazing work today.
			@endif
		</p>
	</div>
	<a href="{{ route('todos.create') }}" class="btn btn-glow rounded-3 px-4 py-2 d-flex align-items-center gap-2">
		<i class="bi bi-plus-lg"></i>Add New Task
	</a>
</div>

{{-- ─── BENTO STAT CARDS ─── --}}
<div class="row g-3 mb-4 anim-2">

	<div class="col-12 col-sm-4">
		<div class="stat-card violet h-100">
			<div class="d-flex align-items-center gap-3">
				<div class="stat-icon violet">
					<i class="bi bi-list-task"></i>
				</div>
				<div>
					<div class="stat-number text-light">{{ $todos->count() }}</div>
					<div class="stat-label">Total Tasks</div>
				</div>
			</div>
		</div>
	</div>

	<div class="col-6 col-sm-4">
		<div class="stat-card green h-100">
			<div class="d-flex align-items-center gap-3">
				<div class="stat-icon green">
					<i class="bi bi-check2-circle"></i>
				</div>
				<div>
					<div class="stat-number" style="color:#34d399;">{{ $todos->where('completed', true)->count() }}</div>
					<div class="stat-label">Completed</div>
				</div>
			</div>
		</div>
	</div>

	<div class="col-6 col-sm-4">
		<div class="stat-card amber h-100">
			<div class="d-flex align-items-center gap-3">
				<div class="stat-icon amber">
					<i class="bi bi-hourglass-split"></i>
				</div>
				<div>
					<div class="stat-number" style="color:#fbbf24;">{{ $todos->where('completed', false)->count() }}</div>
					<div class="stat-label">Pending</div>
				</div>
			</div>
		</div>
	</div>
</div>

{{-- ─── PROGRESS ─── --}}
@if($todos->count() > 0)
@php $pct = round(($todos->where('completed', true)->count() / $todos->count()) * 100); @endphp
<div class="glass-card p-3 mb-4 anim-3">
	<div class="d-flex align-items-center justify-content-between mb-2">
		<span class="section-eyebrow d-flex align-items-center gap-1">
			<i class="bi bi-bar-chart-fill" style="color:var(--violet-light);"></i>
			Overall Completion
		</span>
		<span class="status-pill violet">{{ $pct }}%</span>
	</div>
	<div class="progress" style="height:7px;">
		<div class="progress-bar-violet" style="width: {{ $pct }}%;"></div>
	</div>
</div>
@endif

{{-- ─── TASK LIST ─── --}}
<div class="glass-card overflow-hidden anim-4">

	{{-- Card Header --}}
	<div class="px-4 py-3 d-flex align-items-center justify-content-between border-bottom"
	     style="border-color: var(--glass-border) !important;">
		<h2 class="fw-bold text-light mb-0 d-flex align-items-center gap-2" style="font-size:0.95rem;">
			<i class="bi bi-lightning-charge-fill" style="color:var(--violet-light);"></i>
			All Tasks
		</h2>
		<span class="status-pill violet">{{ $todos->count() }} items</span>
	</div>

	{{-- Task Items --}}
	@if($todos->count() === 0)
		<div class="empty-state">
			<div class="mb-3" style="font-size:4rem;opacity:0.25;">📋</div>
			<h5 class="fw-bold text-secondary mb-2">Nothing here yet</h5>
			<p class="text-secondary mb-4" style="font-size:0.875rem;">
				Create your first task and start being productive!
			</p>
			<a href="{{ route('todos.create') }}" class="btn btn-glow rounded-3 px-4">
				<i class="bi bi-plus-circle-fill me-2"></i>Create First Task
			</a>
		</div>
	@else
		@foreach($todos as $todo)
		<div class="task-item d-flex align-items-center justify-content-between gap-3 {{ $todo->completed ? 'done' : '' }}"
		     style="animation: fadeSlideUp 0.4s {{ $loop->index * 0.05 }}s ease both;">

			{{-- Left: Icon + Title + Badge --}}
			<div class="d-flex align-items-center gap-3 overflow-hidden flex-grow-1">
				<div class="task-check-icon {{ $todo->completed ? 'done-icon' : 'pending' }}">
					<i class="bi {{ $todo->completed ? 'bi-check-lg' : 'bi-circle' }}"></i>
				</div>
				<div class="overflow-hidden">
					<p class="mb-0 fw-semibold text-truncate
					          {{ $todo->completed ? 'text-decoration-line-through text-secondary' : 'text-light' }}"
					   style="font-size:0.9rem;">
						{{ $todo->title }}
					</p>
				</div>
				<span class="status-pill {{ $todo->completed ? 'done' : 'pending' }} d-none d-sm-inline-flex flex-shrink-0">
					{{ $todo->completed ? 'Done' : 'Pending' }}
				</span>
			</div>

			{{-- Right: Actions --}}
			<div class="d-flex gap-2 flex-shrink-0">
				@if(!$todo->completed)
				<a href="{{ route('todos.complete', $todo->id) }}"
				   class="btn btn-sm btn-glass rounded-pill px-3 d-flex align-items-center gap-1"
				   title="Mark complete">
					<i class="bi bi-check-lg" style="color:#34d399;"></i>
					<span class="d-none d-md-inline" style="font-size:0.8rem;color:var(--text-secondary);">Complete</span>
				</a>
				@endif
				<a href="{{ route('todos.show', $todo->id) }}"
				   class="btn btn-sm btn-glass rounded-pill px-3 d-flex align-items-center gap-1"
				   title="View">
					<i class="bi bi-arrow-right" style="color:var(--violet-light);"></i>
				</a>
			</div>
		</div>
		@endforeach

		{{-- Footer --}}
		<div class="px-4 py-3 border-top d-flex align-items-center gap-2"
		     style="border-color: var(--glass-border) !important;">
			<i class="bi bi-info-circle" style="color:var(--violet-light);font-size:0.85rem;"></i>
			<small class="text-secondary">
				{{ $todos->where('completed', true)->count() }} of {{ $todos->count() }} tasks completed
			</small>
		</div>
	@endif
</div>

@endsection
