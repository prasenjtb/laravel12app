@if (session('status'))
    <div class="alert alert-success">
        {{ session('status') }}
    </div>
@endif

<div>
    <h1>:: Students List :: </h1>
    <form method="GET" action="/searchstudent">
        @csrf
        <input type="text" name="search" placeholder="Search by name or email" value="{{ isset($searchTerm) ? $searchTerm : '' }}">
        <button type="submit" class="btn btn-primary">Search</button>
        <button type="reset" class="btn btn-primary">Reset</button>
        <button type="button" onclick="window.location='{{ route('students.index') }}'" class="btn btn-primary">Cancel</button>
    </form>
    <form method="POST" action="/deletemultistudent">
        @csrf
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>Select</th>
            <th>ID ( {{ $count }} ) </th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Batch</th>
            <td>Created</th>
            <th>Action</th>
            <th>Edit</th>
        </tr>
    @foreach($data as $student)
        </tr>
            <td><input type="checkbox" name="student_ids[]" value="{{ $student->id }}" /></td>
            <td>{{ $student->id }} - (@currency($student->id))</td>
            <td>{{ $student->name }}</td>
            <td>{{ $student->email }}</td>
            <td>{{ $student->phone }}</td>
            <td>{{ $student->batch }}</td>
            <td>@datetime($student->created_at)</td>
            <td><a href="/deletestudent/{{ $student->id }}">Delete</a></td>
            <td><a href="/editstudent/{{ $student->id }}">Edit</a></td>
        </tr>
    @endforeach
    </table>
    <button type="submit">Delete Selected</button>
    
    </form>
    <br />
    {{ $data->links() }} <!-- Pagination Links -->
    <a href="/addstudent">Add New Student</a>
    <!-- Live as if you were to die tomorrow. Learn as if you were to live forever. - Mahatma Gandhi -->
</div>

<style>
    .w-5,h-5 {
        width: 20px;
        height: 20px;
    }
