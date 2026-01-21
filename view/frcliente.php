<div class="card">
    <div class="card-header">
        <button type="button" class="btn btn-info" data-toggle="modal" data-target="#newcliente">						
            Nuevo cliente
        </button>
    </div>

    <div class="table-responsive">
        <table class="table table-striped mb-0" style="background-color: white;">
            <thead class="bg-info text-white">
            <tr class="text-center">
                    <th>documento</th>
                    <th>nombre</th>
                    <th>email</th>
                    <th>Precio Venta</th>
                    <th>Imagen</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($this->model->Listar() as $r): ?> 
                <tr class="text-center">
                    <td><?php echo $r->documento; ?></td>
                    <td><?php echo $r->nombre; ?></td>
                    <td><?php echo $r->email; ?></td>
                    <td><?php echo $r->precio_venta; ?></td>
                    <td>
                        <!-- Enlace que activa el modal -->
                        <a href="#" data-bs-toggle="modal" data-bs-target="#imagenModal<?php echo $r->id; ?>">
                            <img src="<?php echo $r->imagen; ?>" class="img-thumbnail shadow-sm" width="50px" style="cursor: pointer">
                        </a>
                        <!-- Modal -->
                        <div class="modal fade" id="imagenModal<?php echo $r->id; ?>" tabindex="-1" aria-labelledby="modalLabel<?php echo $r->id; ?>" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header bg-primary text-white">
                                        <h5 class="modal-title" id="modalLabel<?php echo $r->id; ?>"><?php echo $r->nombre; ?></h5>
                                        <button type="button" class="close rounded-pill" data-dismiss="modal" aria-label="Close">
                                        <i data-feather="x"></i>                                    
                                    </div>
                                    <div class="modal-body text-center">
                                        <img src="<?php echo $r->imagen; ?>" class="img-fluid rounded shadow">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="btn-group">
                        <div class="btn-group">
							<a data-toggle="modal" data-target="#edit_<?php echo $r->id; ?>" class="btn icon icon-left btn-primary"><i data-feather="edit"></i></a>
							<a data-toggle="modal" data-target="#delete_<?php echo $r->id; ?>" class="btn icon icon-left btn-danger"><i data-feather="trash-2"></i></a>                        
						</div>                    
                        </div>    
                    </td> 
                </tr>
                <!-- MODAL EDITAR cliente -->
                <div class="modal fade" id="edit_<?php echo $r->id; ?>" tabindex="-1" role="dialog" aria-labelledby="editLabel_<?php echo $r->id; ?>" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-scrollable">
                        <div class="modal-content">
                            <div class="modal-header bg-primary text-white">
                                <h4>Editar cliente</h4>
								<button type="button" class="close rounded-pill" data-dismiss="modal" aria-label="Close"><i data-feather="x"></i></button>			
                            </div>
                            <div class="modal-body">
                            	<form id="frm-cliente-edit" action="?c=cliente&a=InsEditar&ac=editar" method="post" enctype="multipart/form-data">
                            		<input type="hidden" name="id" value="<?php echo $r->id; ?>">
                                    <input type="hidden" name="fecha" value="<?php echo date('Y-m-d'); ?>">    	
                            		<div class="form-group">
                                		<label>documento</label>
                                		<input type="number" name="documento" class="form-control" value="<?php echo $r->documento; ?>" required>
                            		</div>
                                    <div class="form-group label-floating">
							            <label class="control-label">Codigo</label>
                                        <input type="number" name="codigo" class="form-control" value="<?php echo $r->codigo; ?>" required>
						            </div>
									<div class="form-group label-floating">
										<label class="control-label">nombre</label>
                                		<input type="text" name="nombre" class="form-control" value="<?php echo $r->nombre; ?>"  required>
									</div>
							    	<div class="form-group label-floating">
								    	<label class="control-label">email</label>
                                    	<input type="number" name="email" class="form-control"  value="<?php echo $r->email; ?>" required>
                                	</div>
									<div class="form-group label-floating">
										<label class="control-label">precio_compra</label>
                                    	<input type="number" name="precio_compra" class="form-control" value="<?php echo $r->precio_compra; ?>"  required>
                                	</div>
                                    <div class="form-group label-floating">
										<label class="control-label">Precio de Venta</label>
                                		<input type="number" name="precio_venta" class="form-control" value="<?php echo $r->precio_venta; ?>" required>
									</div>
                                    <div class="form-group label-floating">
							            <label class="control-label">ventas</label>
                                        <input type="number" name="ventas" class="form-control" value="<?php echo $r->ventas; ?>" required>
                                    </div>
									<div class="modal-footer">
    									<button type="submit" name="actualizar" class="btn btn-info"><i data-feather="edit"></i>&nbsp;&nbsp;Editar</button>
										<button type="button" class="btn btn-danger" data-dismiss="modal"><i data-feather="x-circle"></i> cancelar</button>
									</div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- FIN DEL MODAL EDITAR cliente -->
                <!-- MODAL ELIMINAR cliente -->
                <div class="modal fade" id="delete_<?php echo $r->id; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
					<div class="modal-dialog modal-dialog-scrollable">
                        <div class="modal-content">
                            <div class="modal-header bg-warning">
                                <h4 class="modal-title">Eliminar Registro de cliente</h4>
                                <button type="button" class="close rounded-pill" data-dismiss="modal" aria-label="Close">
                                    <i data-feather="x"></i>
                                </button>			
                            </div>
                            <div class="modal-body">    
                                <p class="text-center">¿Está seguro de ELIMINAR el registro?</p>
                                <h2 class="text-center"><?php echo $r->nombre; ?></h2>
                            </div>
                            <div class="modal-footer">
                                <a href="?c=cliente&a=Eliminar&id=<?php echo $r->id; ?>" class="btn btn-warning">
                                    Eliminar
                                </a>    					
                                <button type="button" class="btn btn-danger" data-dismiss="modal">
                                    <i data-feather="x-circle"></i> Cancelar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>                
				<!-- FIN DEL MODAL ELIMINAR cliente -->
                <!-- FIN DEL foreach -->
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<!-- MODAL NUEVO cliente -->
<div class="modal fade" id="newcliente">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h4>Nuevo cliente</h4>
				<button type="button" class="close rounded-pill" data-dismiss="modal" aria-label="Close"><i data-feather="x"></i></button>			
			</div>
            <div class="modal-body">
            	<form id="frm-cliente" action="?c=cliente&a=InsEditar&ac=nuevo" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="fecha" value="<?php echo date('Y-m-d'); ?>">    	
                        <div class="form-group label-floating">
							<label class="control-label">documento</label>
                            <input type="number" name="documento" class="form-control" required>
                        </div>
						<div class="form-group label-floating">
							<label class="control-label">Codigo</label>
                            <input type="number" name="codigo" class="form-control" required>
						</div>
						<div class="form-group label-floating">
							<label class="control-label">nombre</label>
                            <input type="text" name="nombre" class="form-control"  required>
						</div>
                        <div class="form-group label-floating">
                            <label class="control-label">Imagen</label>
                            <input type="file" name="imagen" class="form-control" required>
                        </div>
						<div class="form-group label-floating">
							<label class="control-label">email</label>
                            <input type="number" name="email" class="form-control"  required>
                        </div>
						<div class="form-group label-floating">
							<label class="control-label">Precio de compra</label>
                            <input type="number" name="precio_compra" class="form-control"  required>
                        </div>
                        <div class="form-group">
						 	<label class="control-label">Precio de Venta</label>
                                <input type="number" name="precio_venta" class="form-control" required>
						</div>						
                        <div class="form-group label-floating">
							<label class="control-label">ventas</label>
                            <input type="number" name="ventas" class="form-control" required>
                        </div>						
					<div class="modal-footer">
    					<button type="submit" name="agregar" class="btn btn-info"><i data-feather="send"></i>&nbsp;&nbsp;Enviar</button>
						<button type="button" class="btn btn-danger" data-dismiss="modal"><i data-feather="x-circle"></i> cancelar</button>
					</div>
				</form>
            </div>
        </div>
    </div>
</div>

<!-- FIN DEL MODAL NUEVO cliente -->

