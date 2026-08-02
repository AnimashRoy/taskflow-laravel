@extends('layouts.app')

@section('title', 'TaskFlow – Edit Task')

@section('content')

{{-- ─── BACK BUTTON ─── --}}
<div class="mb-4 anim-1">
	<a href="{{ route('todos.index') }}" class="btn btn-glass btn-sm rounded-pill px-3 d-inline-flex align-items-center gap-2">
		<i class="bi bi-arrow-left" style="color:var(--violet-light);"></i> Back to Dashboard
	</a>
</div>

<div class="row justify-content-center">
	<div class="col-12 col-md-10 col-lg-8 col-xl-6">

		{{-- ─── PAGE TITLE ─── --}}
		<div class="mb-4 anim-2">
			<p class="page-eyebrow mb-1" style="color: #fbbf24;">
				<i class="bi bi-pencil-square me-1"></i>Modify Task
			</p>
			<h1 class="fw-black mb-1 gradient-text" style="font-size: 2rem; letter-spacing: -0.5px;">
				Update Task
			</h1>
			<p class="text-secondary mb-0" style="font-size: 0.9rem;">
				Refine requirements or modify task descriptions.
			</p>
		</div>

		{{-- ─── FORM CARD ─── --}}
		<div class="glass-card overflow-hidden anim-3">
			<div class="accent-bar warning"></div>

			<div class="p-4 p-md-5">
				<form action="{{ route('todos.update', $todo->id) }}" method="POST">
					@csrf

					{{-- Current Status Overview --}}
					<div class="detail-block p-3 mb-4 d-flex align-items-center gap-3">
						@if($todo->completed)
							<div class="stat-icon green" style="width:38px;height:38px;font-size:1rem;">
								<i class="bi bi-check-circle-fill"></i>
							</div>
							<div>
								<div class="fw-semibold text-light" style="font-size:0.85rem;">Status: Completed</div>
								<div class="text-secondary" style="font-size:0.78rem;">This item is archived as finished.</div>
							</div>
						@else
							<div class="stat-icon amber" style="width:38px;height:38px;font-size:1rem;">
								<i class="bi bi-hourglass-split"></i>
							</div>
							<div>
								<div class="fw-semibold text-light" style="font-size:0.85rem;">Status: Pending</div>
								<div class="text-secondary" style="font-size:0.78rem;">This item is actively in progress.</div>
							</div>
						@endif
					</div>

					{{-- Title --}}
					<div class="mb-4">
						<label for="title" class="form-label-custom d-flex align-items-center gap-1">
							<i class="bi bi-cursor-text" style="color:var(--violet-light);"></i> Task Title
						</label>
						<input
							type="text"
							id="title"
							name="title"
							class="form-control @error('title') is-invalid @enderror"
							value="{{ $todo->title }}"
							autocomplete="off"
							required
						>
						@error('title')
							<div class="invalid-feedback d-flex align-items-center gap-1 mt-2">
								<i class="bi bi-exclamation-circle"></i> {{ $message }}
							</div>
						@enderror
					</div>

					{{-- Details --}}
					<div class="mb-4">
						<label for="details" class="form-label-custom d-flex align-items-center gap-1">
							<i class="bi bi-card-text" style="color:var(--violet-light);"></i> Description & Scope
						</label>
						<textarea
							id="details"
							name="details"
							rows="5"
							class="form-control @error('details') is-invalid @enderror"
							required
						>{{ $todo->details }}</textarea>
						@error('details')
							<div class="invalid-feedback d-flex align-items-center gap-1 mt-2">
								<i class="bi bi-exclamation-circle"></i> {{ $message }}
							</div>
						@enderror
					</div>

					{{-- Actions --}}
					<div class="d-flex gap-3">
						<button type="submit" class="btn btn-glow rounded-3 py-3 fw-bold flex-grow-1 d-flex align-items-center justify-content-center gap-2">
							<i class="bi bi-floppy-fill"></i> Save Changes
						</button>
						<a href="{{ route('todos.show', $todo->id) }}" class="btn btn-glass rounded-3 px-4 py-3 fw-semibold">
							Cancel
						</a>
					</div>
				</form>
			</div>
		</div>

	</div>
</div>

@endsection