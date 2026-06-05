@extends('layouts.app')

@section('title', 'Edit Student Information')

@section('content')
    <h1>Edit Student</h1>
    <form action="{{ route('students.update', $student->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div>
            <label>Full Name:</label><br>
            <input type="text" name="full_name" value="{{ old('full_name', $student->full_name) }}" required>
            @error('full_name')<span>{{ $message }}</span>@enderror
        </div>
        <br>
        <div>
            <label>Course:</label><br>
            <input type="text" name="coures" value="{{ old('coures', $student->coures) }}" required>
            @error('coures')<span>{{ $message }}</span>@enderror
        </div>
        <br>
        <div>
            <label>Age:</label><br>
            <input type="number" name="age" value="{{ old('age', $student->age) }}" required>
            @error('age')<span>{{ $message }}</span>@enderror
        </div>
        <br>
        <div>
            <label>Current Photo:</label><br>
            <img src="{{ asset('storage/'.$student->photo) }}" width="100" height="100">
        </div>
        <br>
        <div>
            <label>New Photo (optional):</label><br>
            <input type="file" name="photo">
            @error('photo')<span>{{ $message }}</span>@enderror
        </div>
        <br>
        <button type="submit"><i class="fa-solid fa-user-pen"></i> Update</button>
        <button type="button" onclick="window.location='{{ route('students.index') }}'">Cancel</button>
    </form>
@endsection
