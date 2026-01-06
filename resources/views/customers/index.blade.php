<a href="{{route("customers.create") }}"> NEW CUSTOMER </a>






@foreach ($customers as $customer)

        
      <br>  <a href="{{route('customers.show',["customer"=>$customer->id])}}">{{$customer->name }} {{ $customer->surname }} <br></b></a>    
        <a href="{{route("customers.edit",["customer" => $customer->id])}}">(Düzenle)</a>
        
        







        <form action="{{ route('customers.destroy', ["customer" => $customer->id]) }}" method="POST">
    
    @csrf
    <input type="hidden" name="_method" value="DELETE">
    <input type="submit" name="submit" value="sil" ><br/>
</form>
      
    
@endforeach