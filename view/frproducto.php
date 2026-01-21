<div class="card">
    <div class="card-header">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newprod">
            Nuevo Producto
        </button>
    </div>
    <div class="table-responsive">
        <table class="table table-striped mb-0" style="background-color: white;">
            <thead class="bg-info text-white">
                <tr>
                    <th>Codigo</th>
                    <th>Categoria</th>
                    <th>Descripcion</th>
                    <th>Cantidad</th>
                    <th>Precio Venta</th>
                    <th>Imagen</th>
                    <th>Accion</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach($this->model->Listar() as $r): ?> 
        <tr>
            <td><?php echo $r->id; ?></td>
            <td><?php echo $r->categoria; ?></td>
            <td><?php echo $r->descripcion; ?></td>
            <td><?php echo $r->stock; ?></td>
            <td><?php echo $r->precio_venta; ?></td>
            <td>
            <!-- Enlace que activa el modal -->
            <a href="#" data-bs-toggle="modal" data-bs-target="#imagenModal<?php echo $r->id; ?>">
                <img src="<?php echo $r->imagen; ?>" class="img-thumbnail" width="50px" style="cursor: pointer">
            </a>
            <!-- Modal -->
            <div class="modal fade" id="imagenModal<?php echo $r->id; ?>" tabindex="-1" aria-labelledby="modalLabel<?php echo $r->id; ?>" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modalLabel<?php echo $r->id; ?>"><?php echo $r->descripcion; ?></h5>
                            <button type="button" class="close rounded-pill" data-dismiss="modal" aria-label="Close"><i data-feather="x"></i>
                            </div>
                        <div class="modal-body">
                            <img src="<?php echo $r->imagen; ?>" class="img-fluid">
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
        <!-- MODAL EDITAR producto -->
        <div class="modal fade" id="edit_<?php echo $r->id; ?>" tabindex="-1" role="dialog" aria-labelledby="editLabel_<?php echo $r->id; ?>" aria-hidden="true">
            <div class="modal-dialog modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h4>Editar producto</h4>
					<button type="button" class="close rounded-pill" data-dismiss="modal" aria-label="Close"><i data-feather="x"></i></button>			
                    </div>
                    <div class="modal-body">
                        <form id="frm-producto-edit" action="?c=producto&a=InsEditar&ac=editar" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?php echo $r->id; ?>">
                    <div class="row">
                        <?php $cat = $this->model->ListasDesplegable('categorias');?>
                        <div class="col-sm-3">
                            <label class="label-control">Categoria</label>
                        </div>
                        <div class="col-sm-9">
                            <select name="id_categoria" class="form-control"value="<?php echo $r->id_categoria; ?>" required>
                                <option value="">Seleccione una categoria</option>
                                <?php foreach ($cat as $reg):?>
                                    <option value="<?php echo $reg->id;?>"
                                            <?php echo ($r->id_categoria==$reg->id) ? 'selected': ''; ?>>
                                            <?php echo $reg->categoria; ?>  
                                    </option>
                                    <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                            <div class="form-group label-floating">
							    <label class="control-label">Codigo</label>
                                        <input type="number" name="codigo" class="form-control" value="<?php echo $r->codigo; ?>" required>
						            </div>
									<div class="form-group label-floating">
										<label class="control-label">Descripcion</label>
                                		<input type="text" name="descripcion" class="form-control" value="<?php echo $r->descripcion; ?>"  required>
									</div>
							    	<div class="form-group label-floating">
								    	<label class="control-label">stock</label>
                                    	<input type="number" name="stock" class="form-control"  value="<?php echo $r->stock; ?>" required>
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
                                    <div class="row">
                                        <div class="col-sm-3">
                                            <label class="label-control">Imagen</label>
                                        </div>
                                        <div class="col-sm-9">
                                            <input type="file" name="imagen" class="form-control">
                                            <img src="<?php echo $r->imagen; ?>" class="img-thumbnail" width="100px">
                                        </div>
                                    </div>
                                    <div class="row">
                                    <div class="col-sm-3">
                                        <label class="label-control">Fecha</label>
                                    </div>
                                        <div class="col-sm-9">
                                            <input type="date('Y-m-d')" name="fecha" class="form-control" value="<?php echo $r->fecha; ?>">
                                        </div>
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
                <!-- FIN DEL MODAL EDITAR producto -->
                <!-- MODAL ELIMINAR producto -->
                <div class="modal fade" id="delete_<?php echo $r->id; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
					<div class="modal-dialog modal-dialog-scrollable">
                        <div class="modal-content">
                            <div class="modal-header bg-warning">
                                <h4 class="modal-title">Eliminar Registro de producto</h4>
                                <button type="button" class="close rounded-pill" data-dismiss="modal" aria-label="Close"><i data-feather="x"></i>
                                </button>			
                            </div>
                            <div class="modal-body">    
                                <p class="text-center">¿Está seguro de ELIMINAR el registro?</p>
                                <h2 class="text-center"><?php echo $r->descripcion; ?></h2>
                            </div>
                            <div class="modal-footer">
                                <a href="?c=producto&a=Eliminar&id=<?php echo $r->id; ?>" class="btn btn-warning">
                                    Eliminar
                                </a>    					
                                <button type="button" class="btn btn-danger" data-dismiss="modal">
                                    <i data-feather="x-circle"></i> Cancelar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>                
				<!-- FIN DEL MODAL ELIMINAR producto -->
                <!-- FIN DEL foreach -->
    <?php endforeach; ?>

            </tbody>
        </table>
    </div>
</div>
<!-- MODAL NUEVO PRODUCTO -->
<div class="modal fade" id="newprod">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h4>Nuevo Producto</h4>
                <button type="button" class="close rounded-pill" data-dismiss="modal" aria-label="Close"><i data-feather="x"></i></button>			
                </div>
            <div class="modal-body">
            <form id="fr-producto" action="?c=producto&a=InsEditar&ac=nuevo" method="post" enctype="multipart/form-data">
                    <div class="row">
                        <?php $cat = $this->model->ListasDesplegable('categorias');?>
                        <div class="col-sm-3">
                            <label class="label-control">Categoria</label>
                        </div>
                        <div class="col-sm-9">
                            <select name="id_categoria" class="form-control">
                                <option value="">Seleccione una categoria</option>
                                <?php foreach ($cat as $reg):?>
                                    <option value="<?php echo $reg->id;?>">
                                            <?php echo $reg->categoria; ?>  
                                    </option>
                                    <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-3">
                            <label class="label-control">Codigo</label>
                        </div>
                        <div class="col-sm-9">
                            <input type="number" name="codigo" class="form-control" placeholder="Ingrese la categoria">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-3">
                            <label class="label-control">Descripcion</label>
                        </div>
                        <div class="col-sm-9">
                            <input type="text" name="descripcion" class="form-control" placeholder="Ingrese la categoria">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-3">
                            <label class="label-control">Stock</label>
                        </div>
                        <div class="col-sm-9">
                            <input type="number" name="stock" class="form-control" placeholder="Ingrese la categoria">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-3">
                            <label class="label-control">Precio compra</label>
                        </div>
                        <div class="col-sm-9">
                            <input type="number" name="precio_compra" class="form-control" placeholder="Ingrese la categoria">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-3">
                            <label class="label-control">Precio_venta</label>
                        </div>
                        <div class="col-sm-9">
                            <input type="number" name="precio_venta" class="form-control" placeholder="Ingrese la categoria">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-3">
                            <label class="label-control">Ventas</label>
                        </div>
                        <div class="col-sm-9">
                            <input type="number" name="ventas" class="form-control" placeholder="Ingrese la categoria">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-3">
                            <label class="label-control">Fecha</label>
                        </div>
                        <div class="col-sm-9">
                            <input type="date" name="fecha" class="form-control">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-3">
                            <label class="label-control">Imagen</label>
                        </div>
                        <div class="col-sm-9">
                            <input type="file" name="imagen" class="form-control">
                            <img src="view/img/productos/default/anonymous.png" class="img-thumbnail" width="100px">
                        </div>
                    </div>
                <div class="modal-footer">
                    <button type="submit" name="agregar" class="btn btn-primary"><i class="bi bi-pencil-square"></i>&nbsp;&nbsp;Enviar 
                    </button>
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal"><i class="bi bi-trash-fill"></i>&nbsp;&nbsp;Cancelar</button>                    
            </form>
            </div>
        </div>
    </div>
</div>
<!-- FIN DEL MODAL NUEVO PRODUCTO -->
        