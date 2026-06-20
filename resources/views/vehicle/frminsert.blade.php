<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <h6>Input {{ $title }} Data</h6>
            </div>
            <form action="{{route('Vehicle.store')}}"method="post" id="frm">
              @csrf
            <div class="card-body px-0 pt-0 pb-2">
              <div class="table-responsive p-0">
                <div class="mb-3">
                  <label for="jenis" class="form-label">Vehicle Type</label>
                 <select class="form-control form-select" name="jenis" id="jenis">
                  <option value="motorcycle">Motorcycle</option>
                  <option value="car">Car</option>
                  <option value="other">Truck/Bus/Other</option>
                </select>
              </div>
                </div>
                <div class="mb-3">
                 <label for="perjam_pertama" class="form-label">FIRST HOUR CHARGES</label>
                    <input type="text" class="form-control" id="perjam_pertama" name="perjam_pertama" placeholder="Input First Hour Charges">
                </div>
                <div class="mb-3">
                 <label for="perjam_berikutnya" class="form-label">NEXT HOURLY CAHRGES</label>
                    <input type="text" class="form-control" id="perjam_berikutnya" name="perjam_berikutnya" placeholder="Input Next Hourly Charges">
                </div>
                <div class="mb-3">
                 <label for="max_perhari" class="form-label">MAX COST PER DAY</label>
                    <input type="text" class="form-control" id="max_perhari" name="max_perhari" placeholder="Input Max Cost Per Day">
                </div>
                    <a href="{{ route('Vehicle.index') }}" class="btn btn-danger me-3">Cancel</a>
                    <button type="button" class="btn btn-success" id="btnSimpan">Save New {{$title}}</button>
                </div>
              </div>
</form>
            </div>
          </div>
        </div>
        <script>
          var frm = document.getElementById('frm');
          var btnSimpan = document.getElementById('btnSimpan');
          var jenis = document.getElementById('jenis');
          var perjam_pertama = document.getElementById('perjam_pertama');
          var perjam_berikutnya= document.getElementById('perjam_berikutnya');
          var max_perhari = document.getElementById('max_perhari');
         
        
        btnSimpan.addEventListener('click', function(){
          if (jenis.value.trim() == ""){
          jenis.focus();
          swal("Invalid Data!!", "Type Cannot Be Empty", "error");         
        }
      
          else if (perjam_pertama.value.trim() == ""){
          perjam_pertama.focus();
          swal("Invalid Data!!", "Type Cannot Be Empty", "error");
        }
       
          else if (perjam_berikutnya.value.trim() == ""){
          perjam_berikutnya.focus();
          swal("Invalid Data!!", "Type Cannot Be Empty", "error");
        }
       
          else if (max_perhari.value.trim() == ""){
          max_perhari.focus();
          swal("Invalid Data!!", "Type Cannot Be Empty", "error");
        }
          else{
            frm.submit();
            
          }
      });
        </script>
      </div>