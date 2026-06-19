							
						<div class="box">
							<div class="box-head">
								<ul class="nav tabs-gray pull-left nav-tabs" data-toggle="tabs">
									<li class="active"><a href="#ma"><i class="fa fa-fw fa-clock-o text-success"></i><span class="text-success"> Mai megkeresések</span></a></li>
									<li><a href="#tegnap"><i class="fa fa-fw fa-reply"></i> Tegnapi megkeresésések</a></li>
									<li><a href="#tegnapelott"><i class="fa fa-fw fa-mail-reply-all"></i> Tegnap elõtti megkeresésések</a></li>
									<li><a href="#osszesites" class="text-danger"><i class="fa fa-fw fa-question-circle text-danger"></i><span class="text-danger"> Eredménytelen helyszínek</span></a></li>
									<li><a href="#ossz-ugyfel" class="text-danger"><i class="fa fa-fw fa-question-circle text-danger"></i><span class="text-danger"> Nem látott ügyfelek</span></a></li>
									<li><a href="#diagram" class="text-success"><i class="fa fa-fw fa-bar-chart-o text-success"></i><span class="text-success"> Összesítõ diagram</span></a></li>
									
								</ul>
							</div>
								<div class="box-body tab-content">
										<div class="tab-pane active" id="ma"><? include('footer.php'); ?></div>
										<div class="tab-pane" id="tegnap"><? include('footer-tegnap.php'); ?></div>
										<div class="tab-pane" id="tegnapelott"><? include('footer-tegnapelott.php'); ?></div>
										<div class="tab-pane" id="osszesites"><? include('footer-osszes.php'); ?></div>
										<div class="tab-pane" id="ossz-ugyfel"><? include('footer-osszes-ugyfel.php'); ?></div>
										<div class="tab-pane" id="diagram"><? include('diagram.php'); ?></div>
									</div>
								</div>
					