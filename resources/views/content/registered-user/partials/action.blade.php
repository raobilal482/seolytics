
<form action="{{route('authenticated.user.seller.tickets.destroy',$row->id)}}" method="POST">
    @csrf
    @method('DELETE')
    <a href={{ route('authenticated.user.seller.tickets.edit',$row->id) }} class="edit btn btn-success btn-sm">Edit</a> 
<button class="delete btn btn-danger btn-sm" type="submit">Delete</button></form>
