    <!DOCTYPE html>
    <html>
    <head>
    <title>Products</title>
    </head>
    <body>
    <h1>Product List</h1>

    @if(session('success'))
        <p style="color:green;">{{ session('success') }}</p>
    @endif

    <a href="{{ route('products.create') }}">Add Product</a>

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Product Name</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Actions</th>
        </tr>

        @foreach($products as $product)

        <tr>
            <td>{{ $product->id }}</td>
           <td>{{ $product->productname }}</td>
           <td>{{ $product->price }}</td>
           <td>{{ $product->quantity }}</td>
           <td>

               <a href="{{ route('products.edit', $product->id) }}">Edit</a>



               <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline;">

                   @csrf

                   @method('DELETE')

                   <button type="submit">Delete</button>

               </form>

           </td>

       </tr>

       @endforeach

   </table>

</body>

</html>

