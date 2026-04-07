<div
    class="modal fade"
    id="workplaceEmployeeReassignModal"
    tabindex="-1"
    aria-labelledby="workplaceEmployeeReassignModalLabel"
    aria-hidden="true"
>
    <div class="modal-dialog">
        <div class="modal-content">
            <form
                method="post"
                action="{{ route('admin.workplace-employee-users.reassign-roster') }}"
                id="workplace-employee-reassign-form"
            >
                @csrf
                @method('PUT')
                <input type="hidden" name="roster_uuid" id="workplace-employee-reassign-roster-uuid" value="">

                <div class="modal-header">
                    <h5 class="modal-title" id="workplaceEmployeeReassignModalLabel">
                        {{ trans('workplace.employee_reassign.modal_title') }}
                    </h5>
                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"
                    ></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted small">
                        {{ trans('workplace.employee_reassign.modal_intro') }}
                    </p>
                    <div class="mb-0">
                        <label class="form-label" for="workplace-employee-reassign-workplace-id">
                            {{ trans('workplace.employee_reassign.workplace_label') }}
                        </label>
                        <select
                            class="form-select"
                            name="workplace_id"
                            id="workplace-employee-reassign-workplace-id"
                            required
                        >
                            <option value="">{{ trans('common.list') }}</option>
                            @foreach ($filterWorkplaces as $workplace)
                                <option value="{{ $workplace->id }}">{{ $workplace->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        {{ trans('workplace.employee_reassign.cancel') }}
                    </button>
                    <button type="submit" class="btn btn-gray-800">
                        {{ trans('workplace.employee_reassign.submit') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
