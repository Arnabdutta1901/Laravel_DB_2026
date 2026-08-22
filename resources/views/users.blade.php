<div>
  <h1>Welcome to Users </h1>
  {{-- <h1>{{ print_r($data) }}</h1> --}}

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
     @foreach ($users as $user)
        <tr>
          <td>{{$user->Id }}</td>
         <td>{{$user->name }}</td>
         <td>{{ $user->email }}</td>
         <td>{{ $user->phone }}</td>
        </tr>
     @endforeach
   </tbody>
   {{-- <li>
     <h1>{{ $data[0]->name }}</h1>
   </li> --}}
  </table>
</div>
