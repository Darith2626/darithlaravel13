<link rel="stylesheet" href="{{ asset('css/listcategory.css') }}">
<div class="container">
    <h1>LIST CATEGORY FORM</h1>
    <li>
        <a href="{{ url('/category/101/Water') }}">CATEGORY 01</a>
    </li>
    <li>
        <a href="{{ url('/category/102/Beer') }}">CATEGORY 02</a>
    </li>
    <li>
        <a href="{{ url('/category/103/Drinks') }}">CATEGORY 03</a>
    </li>   
    <li>
        <a href="{{ url('/category/104/Food') }}">CATEGORY 04</a>
    </li>
    <li>
        <a href="{{ url('/category/105/Meat') }}">CATEGORY 05</a>
    </li>
    @if(isset($id) && isset($name))
        <div class="result-box">
            <h3>Category ID = {{ $id }}</h3>
            <h3>Category Name = {{ $name }}</h3>
        </div>
    @endif 
</div>