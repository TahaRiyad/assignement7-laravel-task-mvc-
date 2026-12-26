@csrf
<div class="mb-3">
    <label for="title" class="form-label">Title</label>
    <input id="title" name="title" value="{{ old('title', $course->title ?? '') }}"
           class="form-control @error('title') is-invalid @enderror"
           maxlength="255" autocomplete="off" required
           @error('title') aria-describedby="title-error" aria-invalid="true" @enderror>
    @error('title')<div id="title-error" class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="description" class="form-label">Description</label>
    <textarea id="description" name="description" rows="3" maxlength="5000"
              class="form-control @error('description') is-invalid @enderror"
              @error('description') aria-describedby="description-error" aria-invalid="true" @enderror>{{ old('description', $course->description ?? '') }}</textarea>
    @error('description')<div id="description-error" class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="price" class="form-label">Price</label>
        <input id="price" type="number" step="0.01" min="0" max="99999999.99" inputmode="decimal"
               name="price" value="{{ old('price', $course->price ?? '') }}"
               class="form-control @error('price') is-invalid @enderror" required
               @error('price') aria-describedby="price-error" aria-invalid="true" @enderror>
        @error('price')<div id="price-error" class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6 mb-3">
        <label for="duration" class="form-label">Duration (hours)</label>
        <input id="duration" type="number" step="1" min="1" max="100000" inputmode="numeric"
               name="duration" value="{{ old('duration', $course->duration ?? '') }}"
               class="form-control @error('duration') is-invalid @enderror" required
               @error('duration') aria-describedby="duration-error" aria-invalid="true" @enderror>
        @error('duration')<div id="duration-error" class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<button type="submit" class="btn btn-primary">{{ $button }}</button>
<a href="{{ route('courses.index') }}" class="btn btn-outline-secondary">Cancel</a>
