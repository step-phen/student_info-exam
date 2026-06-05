@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <h1>Students Information System</h1>
    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif
    <button onclick="window.location='{{ route('students.create') }}'"><i class="fa-solid fa-user-plus"></i> Add New Student</button>
    <br><br>
    <table border="1">
        <thead>
            <tr>
                <th>Student No.</th>
                <th>Photo</th>
                <th>Name</th>
                <th>Course</th>
                <th>Age</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($students as $student)
            <tr>
                <td>{{ $student->id }}</td>
                <td><img src="{{ asset('storage/'.$student->photo) }}" width="50" height="50"></td>
                <td>{{ $student->full_name }}</td>
                <td>{{ $student->coures }}</td>
                <td>{{ $student->age }}</td>
                <td>
                    <form action="{{ route('students.show', $student->id) }}" method="GET" style="display:inline">
                        <button type="submit"><i class="fa-solid fa-eye"></i>View</button>
                    </form>
                    <form action="{{ route('students.edit', $student->id) }}" method="GET" style="display:inline">
                        <button type="submit"><i class="fa-solid fa-pen-to-square"></i>Edit</button>
                    </form>
                    <form action="{{ route('students.destroy', $student->id) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Are you sure?')"><i class="fa-solid fa-trash"></i>Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection
