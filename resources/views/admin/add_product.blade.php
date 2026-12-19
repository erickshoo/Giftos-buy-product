<!DOCTYPE html>
<html>
  <head> 
   @include('admin.css')
  </head>
  <body>
    @include('admin.header')    

    @include('admin.sidebar')   
      <!-- Sidebar Navigation end-->
      <div class="page-content">
        <div class="page-header">
          <div class="container-fluid">

          <div class="dev_deg">

          <form>

            <div>
                <label>Product Title</label>
                <input type="text" name="title" placeholder="Enter product title">
            </div>

            <div>
                <label>Description</label>
                <textarea name="description" placeholder="Enter product description"></textarea>  
            </div>

            <div>
                <label>Price</label>
                <input type="text" name="price" placeholder="Enter product price">  
            </div>

            <div>
                <label>Quantity</label>
                <input type="number" name="quantity" placeholder="Enter product quantity">
            </div>

             <div>
                <label>Product Category</label>
                <select>
                <option>abc</option>
                </select>
            </div>

            <div>
                <label>Product Image</label>
                <input type="file" name="image">
            </div>

            <div>
                <button type="submit">Add Product</button>
            </div>


    

          </form>

          </div>


        </div>
      </div>
    </div>
    <!-- JavaScript files-->
    <script src="{{ asset('admincss/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('admincss/vendor/popper.js/umd/popper.min.js') }}"> </script>
    <script src="{{ asset('admincss/vendor/bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('admincss/vendor/jquery.cookie/jquery.cookie.js') }}"> </script>
    <script src="{{ asset('admincss/vendor/chart.js/Chart.min.js') }}"></script>
    <script src="{{ asset('admincss/vendor/jquery-validation/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('admincss/js/charts-home.js') }}"></script>
    <script src="{{ asset('admincss/js/front.js') }} "></script>
  </body>
</html>