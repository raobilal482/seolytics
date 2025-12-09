<!-- Edit Language Modal -->
<div class="modal fade" id="editLanguageModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-simple">
    <div class="modal-content p-3 p-md-5">
      <div class="modal-body">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="text-center mb-4">
          <h3>Edit Language</h3>
          <p>Edit permission as per your requirements.</p>
        </div>
        <form id="editLanguageForm" class="row">
          <input type="hidden" id="id" name="id">
          <div class="col-sm-9">
            <label class="form-label" for="name">Language Name</label>
            <input type="text" id="name" name="name" class="form-control" placeholder="Language Name" tabindex="-1" />
          </div>
          <div class="col-sm-3 mb-3">
            <label class="form-label invisible d-none d-sm-inline-block">Button</label>
            <button type="submit" class="btn btn-primary mt-1 mt-sm-0">Update</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<!--/ Edit Language Modal -->
