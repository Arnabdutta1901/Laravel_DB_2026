<div>
  <h1>Welcome to Users </h1>

  <table border="1" width="300px">
    <thead>
        <tr>
        <th width="100px">Name</th>
        <th width="100px">Email</th>
        <th width="100px">Phone</th>
        </tr>
   </thead>
   <tbody>
     @foreach ($users as $user)
        <tr>
         <td>{{$user->name }}</td>
         <td>{{ $user->email }}</td>
         <td>{{ $user->phone }}</td>
        </tr>
     @endforeach
   </tbody>
  </table>
</div>
