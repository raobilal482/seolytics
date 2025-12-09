
<!-- Add Role Modal -->
<div class="modal fade" id="addTicketModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-simple modal-dialog-centered modal-add-new-role">
        <div class="modal-content p-3 p-md-5">
            <div class="modal-body">
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          <div class="text-center mb-4">
            <h3 class="role-title">Add New Ticket</h3>
            <p>Add Tickets for complains</p>
          </div>
          <!-- Add role form -->
          <form id="addTicketForm" class="row g-3" method="POST" action="{{ route('authenticated.user.tickets.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="col-12 mb-4">
                <label class="form-label" for="ticket_type_id">Ticket Type</label>
                <select id="ticket_type_id" name="ticket_type_id" value="" class="form-control" tabindex="-1" >
                    <option value="" disabled selected>Select Ticket Type</option>
                    @foreach ($ticket_types as $type)
                    <option value="{{ $type->id }}">{{ $type->name }}</option>
                    @endforeach
                </select>
                @error('ticket_type_id')
                <span class="text-danger">{{ $message }}</span>
            @enderror
            </div>
            <div class="col-12 mb-4">
              <label class="form-label" for="subject">Subject</label>
              <input type="text" id="subject" name="subject" value="" class="form-control" placeholder="Enter a subject" tabindex="-1" />
              @error('subject')
              <span class="text-danger">{{ $message }}</span>
              @enderror
            </div>

              <div class="col-12 mb-4">
                <label class="form-label" for="description">Ticket Description</label>
                <textarea id="description" name="description" value="" class="form-control" placeholder="Enter Description" tabindex="-1" ></textarea>
                @error('description')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
            <div class="col-12 mb-4">
              <label class="form-label" for="ticket_image">Attach Ticket Image</label>
              <input type="file" id="ticket_image" name="ticket_image[]" multiple value="" class="form-control"
               tabindex="-1" accept="image/*" />
              @error('subject')
              <span class="text-danger">{{ $message }}</span>
              @enderror
            </div>

            <div class="col-12 text-center">
              <button type="submit" class="btn btn-primary me-sm-3 me-1">Add Ticket</button>
              <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="modal" aria-label="Close">Cancel</button>
            </div>
          </form>
          <!--/ Add role form -->
        </div>
      </div>
    </div>
  </div>
  <!--/ Add Role Modal -->
