<form method="POST" action="{{ route('listDoctor.update', $doctor->id) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="text-center mb-3">
        @if($doctor->avatar)
        <img src="{{ asset('storage/' . $doctor->avatar) }}"
            style="width:100px;height:100px;object-fit:cover;"
            class="rounded-circle border">
        @else
        <i class="bi bi-person-circle text-primary" style="font-size:80px;"></i>
        @endif
    </div>

    <div class="mb-3">
        <label>Avatar (kosongkan jika tidak diubah)</label>
        <input type="file" name="avatar" class="form-control" accept="image/*">
    </div>

    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" value="{{ $doctor->name }}">
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="{{ $doctor->email }}">
    </div>

    <div class="mb-3">
        <label>Specialization</label>
        <select name="specialization_id" class="form-select">
            @foreach($specializations as $s)
                <option value="{{ $s->id }}" {{ $doctor->doctorProfile?->specialization_id == $s->id ? 'selected' : '' }}>
                    {{ $s->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Experience (years)</label>
        <input type="number" name="experience_years" class="form-control"
            value="{{ $doctor->doctorProfile?->experience_years }}">
    </div>

    <div class="mb-3">
        <label>STR Number</label>
        <input type="text" name="str_number" class="form-control"
            value="{{ $doctor->doctorProfile?->str_number }}">
    </div>

    <div class="mb-3">
        <label>Services <small class="text-muted">(Ctrl/Cmd untuk multi-select)</small></label>
        <select name="service_ids[]" class="form-select" multiple style="height: 150px;">
            @foreach($services as $s)
                @php $selected = false; @endphp
                @foreach($doctor->doctorProfile?->services ?? [] as $ds)
                    @if($ds->id == $s->id)
                        @php $selected = true; @endphp
                    @endif
                @endforeach
                <option value="{{ $s->id }}" {{ $selected ? 'selected' : '' }}>
                    {{ $s->service_name }}
                </option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
</form>