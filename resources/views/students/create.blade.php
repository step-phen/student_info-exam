@extends('layouts.app')

@section('title', 'Add Student')

@section('content')
    <h1>Add New Student</h1>
    <form action="{{ route('students.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div>
            <label>Full Name:</label><br>
            <input type="text" name="full_name" value="{{ old('full_name') }}" required>
            @error('full_name')<span>{{ $message }}</span>@enderror
        </div>
        <br>
        <div>
            <label>Course:</label><br>
            <input type="text" name="coures" value="{{ old('coures') }}" required>
            @error('coures')<span>{{ $message }}</span>@enderror
        </div>
        <br>
        <div>
            <label>Age:</label><br>
            <input type="number" name="age" value="{{ old('age') }}" required>
            @error('age')<span>{{ $message }}</span>@enderror
        </div>
        <br>
        <div>
            <label>Photo:</label><br>
            <i class="fa-solid fa-image"></i><input type="file" name="photo" required>
            @error('photo')<span>{{ $message }}</span>@enderror
        </div>
        <br>
        <button type="submit"><i class="fa-solid fa-floppy-disk"></i> Save</button>
        <button type="button" onclick="window.location='{{ route('students.index') }}'"><i class="fa-solid fa-ban"></i> Cancel</button>
    </form>
@endsection
