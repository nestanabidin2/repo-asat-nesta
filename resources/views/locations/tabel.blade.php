<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <h6>Data</h6>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
              <div class="table-responsive p-0">
                <table class="table align-items-center justify-content-center mb-0">
                  <thead>
                    <tr>
                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder text-center opacity-7 ps-2">no</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder text-center opacity-7 ps-2">LOCATION NAME</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder text-center opacity-7 ps-2">MAX MOTORCYCLE</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder text-center opacity-7 ps-2">MAX CAR</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder text-center opacity-7 ps-2">MAX TRUCK/BUS/OTHER</th>
                     <th></th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($datas as $nmr => $data)
                    <tr class="cursor-pointer">
                     <td>
                        <p class="text-sm font-weight-bold text-center mb-0">{{ $nmr + 1 }}</p>
                      </td>
                        <td>
                        <p class="text-sm font-weight-bold text-center mb-0">{{ $data -> locations_name }}</p>
                      </td>
                      <td>
                        <p class="text-sm font-weight-bold text-center mb-0">{{ $data -> max_motorcycle }}</p>
                      </td>
                      <td>
                        <p class="text-sm font-weight-bold text-center mb-0">{{ $data -> max_car }}</p>
                      </td>
                      <td>
                        <p class="text-sm font-weight-bold text-center mb-0">{{ $data -> max_other }}</p>
                      </td>
                      <td>
                        <a href="{{ route('Locations.show', $data->id) }}" title="View">
                          <i class="fa-solid fa-eye text-info"></i>
                        </a>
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