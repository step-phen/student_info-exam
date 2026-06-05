@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
    <h1>Student Details</h1>
    <div>
        <img src="{{ asset('storage/'.$student->photo) }}" width="200" height="200">
    </div>
    <p><strong>ID:</strong> {{ $student->id }}</p>
    <p><strong>Full Name:</strong> {{ $student->full_name }}</p>
    <p><strong>Course:</strong> {{ $student->coures }}</p>
    <p><strong>Age:</strong> {{ $student->age }}</p>
    <p><strong>Created:</strong> {{ $student->created_at }}</p>
    <br>
    <form action="{{ route('students.index') }}" method="GET" style="display: inline;">
        <button type="submit"><i class="fa-solid fa-rotate-left"></i> Back</button>
    </form>
    <form action="{{ route('students.edit', $student->id) }}" method="GET" style="display: inline;">
        <button type="submit"><i class="fa-solid fa-user-pen"></i> Edit</button>
    </form>
@endsection
