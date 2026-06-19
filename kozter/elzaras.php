				<div class="modal fade" id="formModal" tabindex="-1" role="dialog" aria-labelledby="formModalLabel" aria-hidden="true">
					<div class="modal-dialog">
						<div class="modal-content">
							<div class="modal-header">
								<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
								<h4 class="modal-title" id="formModalLabel">Ügyfél ideiglenes kivétele a listából</h4>
							</div>
							<form name= "elzaras_rogzit" class="form-horizontal form-banded form-bordered" action="adatbevitel.php" method="post" role="form">
								<div class="modal-body">
									<div class="form-group">
										<div class="col-sm-3">
											<label for="email1" class="control-label">Ügyfél</label>
										</div>
										<div class="col-sm-9">
											<input type="text" name="uid" id="email1" class="form-control" placeholder="Email">
										</div>
									</div>
									<div class="form-group">
										<div class="col-sm-3">
											<label class="control-label">Dátum</label>
										</div>
										<div class="col-sm-9">
											<input type="text" class="form-control">
										</div>
									</div>
									<div class="form-group">
										<div class="col-sm-3">
										</div>
										<div class="col-sm-9">
											<div class="checkbox">
												<label>
													FIGYELEM! A megjelölt dátumot követõ napon lesz újra elérhetõ a rendszerben!
												</label>
											</div>
										</div>
									</div>
								</div>
								<div class="modal-footer">
									<button type="button" class="btn btn-default" data-dismiss="modal">Mégse</button>
									<button type="button" class="btn btn-primary">Ügyfél rögzítése</button>
								</div>
							</form>
						</div>
					</div>
				</div>
<script>

$('#sandbox-container input').datepicker({
    format: "yyyy-mm-dd",
    weekStart: 1,
    maxViewMode: 1,
    todayBtn: "linked",
    language: "hu",
    daysOfWeekHighlighted: "0,6",
    autoclose: true,
    todayHighlight: true
});

</script>