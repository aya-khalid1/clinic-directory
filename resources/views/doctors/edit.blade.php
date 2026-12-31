@extends('layouts.app')

@section('title', 'Edit Doctor')

@section('content')
    @php($input = 'w-full px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-sm focus:outline-none focus:border-sky-500')

    <div class="max-w-2xl mx-auto bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm">
        <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white mb-5">Edit Doctor</h1>

        <form method="POST" action="{{ route('doctors.update', $doctor) }}" class="space-y-4" novalidate>
            @csrf
            @method('PUT')

            @foreach ([
                ['name', 'Full Name', 'text'],
                ['experience_years', 'Years of Experience', 'number'],
                ['fee', 'Consultation Fee (JOD)', 'number'],
                ['avatar', 'Photo URL (optional)', 'url'],
            ] as [$field, $label, $type])
                <div>
                    <label for="{{ $field }}" class="block text-xs font-bold mb-1">{{ $label }}</label>
                    <input id="{{ $field }}" name="{{ $field }}" type="{{ $type }}" value="{{ old($field, $doctor->$field) }}" class="{{ $input }}" />
                    @error($field) <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                </div>
            @endforeach

            @foreach ([['specialty_id', 'Specialty', $specialties], ['clinic_id', 'Clinic', $clinics]] as [$field, $label, $options])
                <div>
                    <label for="{{ $field }}" class="block text-xs font-bold mb-1">{{ $label }}</label>
                    <select id="{{ $field }}" name="{{ $field }}" class="{{ $input }}">
                        <option value="">Choose {{ strtolower($label) }}</option>
                        @foreach ($options as $option)
                            <option value="{{ $option->id }}" @selected(old($field, $doctor->$field) == $option->id)>{{ $option->name }}</option>
                        @endforeach
                    </select>
                    @error($field) <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                </div>
            @endforeach

            <div>
                <label for="bio" class="block text-xs font-bold mb-1">Bio</label>
                <textarea id="bio" name="bio" rows="3" class="{{ $input }}">{{ old('bio', $doctor->bio) }}</textarea>
                @error('bio') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="available" value="1" @checked($errors->any() ? old('available') : $doctor->available) />
                Available for booking
            </label>

            <div class="flex items-center gap-3">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-sm font-bold smooth-transition">Update Doctor</button>
                <a href="{{ route('doctors.index') }}" class="text-sm font-semibold text-slate-500">Cancel</a>
            </div>
        </form>
    </div>
@endsection
