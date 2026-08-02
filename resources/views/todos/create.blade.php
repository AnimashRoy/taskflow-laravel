@extends('layouts.app')

@section('title', 'TaskFlow – Create Task')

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
			<p class="page-eyebrow mb-1">
				<i class="bi bi-plus-circle me-1"></i>New Entry
			</p>
			<h1 class="fw-black mb-1 gradient-text" style="font-size: 2rem; letter-spacing: -0.5px;">
				Create Task
			</h1>
			<p class="text-secondary mb-0" style="font-size: 0.9rem;">
				Define clear objectives and actionable steps to boost efficiency.
			</p>
		</div>

		{{-- ─── FORM CARD ─── --}}
		<div class="glass-card overflow-hidden anim-3">
			<div class="accent-bar"></div>

			<div class="p-4 p-md-5">
				<form action="{{ route('todos.store') }}" method="POST">
					@csrf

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
							placeholder="What needs to be accomplished?"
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
							placeholder="Add context, sub-tasks, deliverables, or target links..."
							required
						></textarea>
						@error('details')
							<div class="invalid-feedback d-flex align-items-center gap-1 mt-2">
								<i class="bi bi-exclamation-circle"></i> {{ $message }}
							</div>
						@enderror
					</div>

					{{-- Info Box --}}
					<div class="detail-block p-3 mb-4 d-flex align-items-center gap-3" style="background: rgba(124,58,237,0.06); border-color: rgba(124,58,237,0.2);">
						<div class="stat-icon violet" style="width:36px;height:36px;font-size:1rem;">
							<i class="bi bi-info-circle-fill"></i>
						</div>
						<div style="font-size: 0.825rem; color: var(--text-secondary);">
							Tasks are initialized with a status of <strong class="text-light">Pending</strong> and can be marked as complete once completed.
						</div>
					</div>

					{{-- Submit Button --}}
					<div class="d-grid">
						<button type="submit" class="btn btn-glow rounded-3 py-3 fw-bold d-flex align-items-center justify-content-center gap-2">
							<i class="bi bi-check2-circle fs-5"></i> Create & Publish Task
						</button>
					</div>
				</form>
			</div>
		</div>

	</div>
</div>

@endsection