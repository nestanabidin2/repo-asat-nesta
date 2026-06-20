<div class="row">
        <div class="col-12">
  <div class="card mb-4">
    <div class="card-header pb-0">
      <h6>Input {{ $title }} Data</h6>
    </div>
    <form action="{{ route('Locations.store') }}" method="post" id="frm">
      @csrf
      <div class="card-body">
        <div class="row g-3">

          <div class="">
            <label for="location_name" class="form-label">Location Name</label>
            <input type="text" class="form-control" id="location_name" name="location_name" placeholder="Input Location Name">
          </div>

          <div class="">
            <label for="max_motorcycle" class="form-label">Max Motorcycle</label>
            <input type="text" class="form-control" id="max_motorcycle" name="max_motorcycle" placeholder="Input Max Motorcycle">
          </div>

          <div class="">
            <label for="max_car" class="form-label">Max Car</label>
            <input type="text" class="form-control" id="max_car" name="max_car" placeholder="Input Max Car">
          </div>

          <div class="">
            <label for="max_other" class="form-label">Max Truck/Bus/Others</label>
            <input type="text" class="form-control" id="max_other" name="max_other" placeholder="Input Max Truck/Bus/Others">
          </div>

        </div>

        <div class="mt-4 text-end">
          <a href="{{ route('Locations.index') }}" class="btn btn-danger me-2 ">Cancel</a>
          <button type="button" class="btn btn-primary" id="btnSimpan">Save New {{ $title }}</button>
        </div>

      </div>
    </form>
  </div>
</div>
        <script>
          var frm = document.getElementById('frm');
          var btnSimpan = document.getElementById('btnSimpan');
          var location_name = document.getElementById('location_name');
          var max_motorcycle = document.getElementById('max_motorcycle');
          var max_car= document.getElementById('max_car');
          var max_other = document.getElementById('max_other');
        
        btnSimpan.addEventListener('click', function(){
          if (location_name.value.trim() == ""){
          location_name.focus();
          swal("Invalid Data!!", "Location Name Cannot Be Empty", "error");         
        }
      
          else if (max_motorcycle.value.trim() == ""){
          max_motorcycle.focus();
          swal("Invalid Data!!", "Max Motorcycle Cannot Be Empty", "error");
        }
       
          else if (max_car.value.trim() == ""){
          max_car.focus();
          swal("Invalid Data!!", "Max Car Cannot Be Empty", "error");
        }
        
          else if (max_other.value.trim() == ""){
          max_other.focus();
          swal("Invalid Data!!", "Max Other Cannot Be Empty", "error");
        }

          else{
            frm.submit();
            
          }
      });
        </script>
      </div>