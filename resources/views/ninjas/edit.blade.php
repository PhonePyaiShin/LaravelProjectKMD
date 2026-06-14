<x-layout>
    <div class="custom-container">
        <div class="custom-card">
            <h2 class="text-danger mb-4">Edit Ninja</h2>

            <form action="{{ route('ninjas.update', $ninja->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Ninja Name -->
                <div class="mb-3">
                    <label for="name" class="form-label">Ninja Name:</label>
                    <input type="text" class="form-control" id="name" name="name"
                        value="{{ old('name', $ninja->name) }}" required>
                </div>

                <!-- Ninja Skill -->
                <div class="mb-3">
                    <label for="skill" class="form-label">Ninja Skill (0-100):</label>
                    <input type="number" class="form-control" id="skill" name="skill"
                        value="{{ old('skill', $ninja->skill) }}" required>
                </div>

                <!-- Ninja Bio -->
                <div class="mb-3">
                    <label for="bio" class="form-label">Biography:</label>
                    <textarea class="form-control" rows="5" id="bio" name="bio" required>{{ old('bio', $ninja->bio) }}</textarea>
                </div>

                <!-- Dojo Selection -->
                <div class="mb-3">
                    <label for="dojo_id" class="form-label">Dojo:</label>
                    <select class="form-select" id="dojo_id" name="dojo_id" required>
                        @foreach ($dojos as $dojo)
                            <option value="{{ $dojo->id }}"
                                {{ $dojo->id == old('dojo_id', $ninja->dojo_id) ? 'selected' : '' }}>
                                {{ $dojo->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-danger mt-2">Save Changes!</button>

                <!-- Validation Errors -->
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show mt-4" role="alert">
                        <strong>Whoops!</strong> There were some problems with your input.
                        <ul class="mt-2 mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
            </form>
        </div>
    </div>
</x-layout>
