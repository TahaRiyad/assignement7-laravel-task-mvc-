@csrf

@if($courses->isEmpty())
    <div class="alert alert-warning" role="alert">
        Add a course before registering a student.
        <a href="{{ route('courses.create') }}" class="alert-link">Add Course</a>
    </div>
@endif

<div class="mb-3">
    <label for="name" class="form-label">Name</label>
    <input id="name" name="name" value="{{ old('name', $student->name ?? '') }}"
           class="form-control @error('name') is-invalid @enderror"
           maxlength="255" autocomplete="name" required
           @error('name') aria-describedby="name-error" aria-invalid="true" @enderror>
    @error('name')<div id="name-error" class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <input id="email" type="email" name="email" value="{{ old('email', $student->email ?? '') }}"
           class="form-control @error('email') is-invalid @enderror"
           maxlength="255" autocomplete="email" required
           @error('email') aria-describedby="email-error" aria-invalid="true" @enderror>
    @error('email')<div id="email-error" class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="phone" class="form-label">Phone</label>
    <input id="phone" type="tel" name="phone" value="{{ old('phone', $student->phone ?? '') }}"
           class="form-control @error('phone') is-invalid @enderror"
           maxlength="20" autocomplete="tel" inputmode="tel"
           @error('phone') aria-describedby="phone-error" aria-invalid="true" @enderror>
    @error('phone')<div id="phone-error" class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="course_id" class="form-label">Course</label>
    <select id="course_id" name="course_id"
            class="form-select @error('course_id') is-invalid @enderror" required
            @disabled($courses->isEmpty())
            @error('course_id') aria-describedby="course-id-error" aria-invalid="true" @enderror>
        <option value="">Select a course</option>
        @foreach($courses as $course)
            <option value="{{ $course->id }}"
                @selected((string) old('course_id', $student->course_id ?? request('course_id')) === (string) $course->id)>
                {{ $course->title }}
            </option>
        @endforeach
    </select>
    @error('course_id')<div id="course-id-error" class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<button type="submit" class="btn btn-primary" @disabled($courses->isEmpty())>{{ $button }}</button>
<a href="{{ route('students.index') }}" class="btn btn-outline-secondary">Cancel</a>
