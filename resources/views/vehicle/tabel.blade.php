<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <h6 class="text-primary"> {{$title}} </h6> Data Tabel
            </div>
            <div class="card-body px-0 pt-0 pb-2">
              <div class="table-responsive p-0">
                <table class="table align-items-center justify-content-center mb-0">
                  <thead>
                    <tr>
                      <th class="text-uppercase text-primary text-xxs font-weight-bolder text-center opacity-7">No.</th>
                      <th class="text-uppercase text-primary text-xxs font-weight-bolder text-center opacity-7 ps-2">VEHICLE TYPE</th>
                      <th class="text-uppercase text-primary text-xxs font-weight-bolder text-center opacity-7 ps-2">FIRST HOUR CHARGES</th>
                      <th class="text-uppercase text-primary text-xxs font-weight-bolder text-center opacity-7 ps-2">NEXT HOURLY CHARGES</th>
                      <th class="text-uppercase text-primary text-xxs font-weight-bolder text-center opacity-7 ps-2">MAX COST PER DAY</th>
                     
                      <th></th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($datas as $nmr => $data)
                    <tr class="cursor-pointer">
                    <td>
                        <p class="text-sm font-weight-bold mb-0 text-center">{{ $nmr +1 }}.</p>
                      </td>
                        <td>
                        <p class="text-sm font-weight-bold mb-0 text-center "> {{ $data->jenis}}</p>
                      </td>
                      <td>
                        <p class="text-sm font-weight-bold mb-0 text-center ">{{ $data->perjam_pertama}}</p>
                      </td>
                      <td>
                        <p class="text-sm font-weight-bold mb-0 text-center">{{ $data->perjam_berikutnya}}</p>
                      </td>
                      <td>
                        <p class="text-sm font-weight-bold mb-0 text-center">{{ $data->max_perhari}}</p>
                      </td>
                  </tr>
                  @endforeach

                  </tbody>
            </table>
              </div>
            </div>
          </div>
        </div>
      </div>