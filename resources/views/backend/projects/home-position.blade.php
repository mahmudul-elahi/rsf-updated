{{-- Picks one of the homepage's places for a project, or leaves it to the usual order. --}}
<div class="mb-3">
    <label for="home_position" class="form-label">Place on the homepage</label>
    <select name="home_position" id="home_position" class="form-select @error('home_position') is-invalid @enderror">
        <option value="">Automatic</option>
        @foreach (range(1, \App\Models\Project::HOME_COUNT) as $place)
            <option value="{{ $place }}" @selected((int) old('home_position', $position) === $place)>{{ $place }}</option>
        @endforeach
    </select>
    @error('home_position')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    <small class="form-text text-muted">The homepage shows {{ \App\Models\Project::HOME_COUNT }} projects. A project that already has this place goes back to automatic.</small>
</div>
