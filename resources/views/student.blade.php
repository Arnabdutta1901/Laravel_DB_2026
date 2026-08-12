<div>
    <h1>Welcome To Student List</h1>
    <table border="1" width="320px">
        <thead>
            <tr>
               <th width="20px">SL</th>
               <th width="100px">Name</th>
               <th width="100px">Email</th>
               <th width="100px">Phone</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $student)
            <tr>
               <td>{{$student->Id }}</td>
               <td>{{$student->name }}</td>
               <td>{{$student->email }}</td>
               <td>{{$student->phone }}</td>
            </tr> 
            @endforeach
        </tbody>  
    </table>
</div>
