@extends('layouts.app')

@section('title', 'TaskFlow – ' . $todo->title)

@section('content')

{{-- ─── BACK BUTTON ─── --}}
<div class="mb-4 anim-1">
	<a href="{{ route('todos.index') }}" class="btn btn-glass btn-sm rounded-pill px-3 d-inline-flex align-items-center gap-2">
		<i class="bi bi-arrow-left" style="color:var(--violet-light);"></i> Back to Dashboard
	</a>
</div>

<div class="row justify-content-center">
	<div class="col-12 col-md-10 col-lg-8 col-xl-6">

		{{-- ─── TASK CARD ─── --}}
		<div class="glass-card overflow-hidden anim-2">
			<div class="accent-bar {{ $todo->completed ? 'success' : 'warning' }}"></div>

			{{-- Header --}}
			<div class="p-4 p-md-5 border-bottom" style="border-color: var(--glass-border) !important;">
				<div class="d-flex align-items-start justify-content-between gap-3 mb-3">
					<span class="status-pill {{ $todo->completed ? 'done' : 'pending' }}">
						<i class="bi {{ $todo->completed ? 'bi-check-circle-fill' : 'bi-clock-fill' }}"></i>
						{{ $todo->completed ? 'Completed' : 'Pending' }}
					</span>
					<span style="font-size: 1.5rem;">{{ $todo->completed ? '✅' : '📝' }}</span>
				</div>

				<h1 class="fw-black text-light mb-0 {{ $todo->completed ? 'text-decoration-line-through text-secondary' : '' }}" style="font-size: 1.75rem; letter-spacing: -0.5px;">
					{{ $todo->title }}
				</h1>
			</div>

			{{-- Body --}}
			<div class="p-4 p-md-5">

				{{-- Description --}}
				<div class="mb-4">
					<div class="form-label-custom d-flex align-items-center gap-1">
						<i class="bi bi-card-text" style="color:var(--violet-light);"></i> Description & Scope
					</div>
					<div class="detail-block">
						<p class="mb-0 text-light">{{ $todo->details }}</p>
					</div>
				</div>

				{{-- Status detail --}}
				<div>
					<div class="form-label-custom d-flex align-items-center gap-1">
						<i class="bi bi-activity" style="color:var(--violet-light);"></i> Task Activity
					</div>
					<div class="detail-block d-flex align-items-center gap-3">
						@if($todo->completed)
							<div class="stat-icon green" style="width:40px;height:40px;font-size:1.1rem;">
								<i class="bi bi-trophy-fill"></i>
							</div>
							<div>
								<div class="fw-semibold" style="color:#34d399;font-size:0.9rem;">Task Completed</div>
								<div class="text-secondary" style="font-size:0.8rem;">All required deliverables for this item have been marked finished.</div>
							</div>
						@else
							<div class="stat-icon amber" style="width:40px;height:40px;font-size:1.1rem;">
								<i class="bi bi-clock-history"></i>
							</div>
							<div>
								<div class="fw-semibold" style="color:#fbbf24;font-size:0.9rem;">In Progress</div>
								<div class="text-secondary" style="font-size:0.8rem;">Action required. Complete and review task items.</div>
							</div>
						@endif
					</div>
				</div>

			</div>

			{{-- Actions Footer --}}
			<div class="px-4 py-3 px-md-5 py-md-4 border-top d-flex align-items-center justify-content-between flex-wrap gap-2" style="border-color: var(--glass-border) !important; background: rgba(255,255,255,0.01);">
				<div class="d-flex gap-2">
					<a href="{{ route('todos.edit', $todo->id) }}" class="btn btn-glass rounded-3 px-3 d-flex align-items-center gap-1">
						<i class="bi bi-pencil-fill" style="color:#fbbf24;"></i> Edit
					</a>
					<a href="{{ route('todos.destroy', $todo->id) }}" class="btn btn-glass rounded-3 px-3 d-flex align-items-center gap-1" onclick="return confirm('Delete this task permanently?')">
						<i class="bi bi-trash3-fill" style="color:#f43f5e;"></i> Delete
					</a>
				</div>

				@if(!$todo->completed)
				<a href="{{ route('todos.complete', $todo->id) }}" class="btn btn-glow rounded-3 px-4 py-2 d-flex align-items-center gap-2">
					<i class="bi bi-check-circle-fill"></i> Mark Complete
				</a>
				@else
				<span class="status-pill done py-2 px-3 fw-semibold">
					<i class="bi bi-check2-all me-1"></i> All Done!
				</span>
				@endif
			</div>
		</div>

	</div>
</div>

@endsection