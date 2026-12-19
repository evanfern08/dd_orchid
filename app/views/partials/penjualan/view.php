<?php
$comp_model = new SharedController;
$page_element_id = "view-page-" . random_str();
$current_page = $this->set_current_page_link();
$csrf_token = Csrf::$token;
//Page Data Information from Controller
$data = $this->view_data;
//$rec_id = $data['__tableprimarykey'];
$page_id = $this->route->page_id; //Page id from url
$view_title = $this->view_title;
$show_header = $this->show_header;
$show_edit_btn = $this->show_edit_btn;
$show_delete_btn = $this->show_delete_btn;
$show_export_btn = $this->show_export_btn;
?>
<section class="page" id="<?php echo $page_element_id; ?>" data-page-type="view"  data-display-type="table" data-page-url="<?php print_link($current_page); ?>">
    <?php
    if( $show_header == true ){
    ?>
    <div  class="bg-light p-3 mb-3">
        <div class="container">
            <div class="row ">
                <div class="col ">
                    <h4 class="record-title">View  Penjualan</h4>
                </div>
            </div>
        </div>
    </div>
    <?php
    }
    ?>
    <div  class="">
        <div class="container">
            <div class="row ">
                <div class="col-md-12 comp-grid">
                    <?php $this :: display_page_errors(); ?>
                    <div  class="card animated fadeIn page-content">
                        <?php
                        $counter = 0;
                        if(!empty($data)){
                        $rec_id = (!empty($data['ID_Penjualan']) ? urlencode($data['ID_Penjualan']) : null);
                        $counter++;
                        ?>
                        <div id="page-report-body" class="">
                            <table class="table table-hover table-borderless table-striped">
                                <!-- Table Body Start -->
                                <tbody class="page-data" id="page-data-<?php echo $page_element_id; ?>">
                                    <tr  class="td-ID_Penjualan">
                                        <th class="title"> Id Penjualan: </th>
                                        <td class="value">
                                            <span  data-value="<?php echo $data['ID_Penjualan']; ?>" 
                                                data-pk="<?php echo $data['ID_Penjualan'] ?>" 
                                                data-url="<?php print_link("penjualan/editfield/" . urlencode($data['ID_Penjualan'])); ?>" 
                                                data-name="ID_Penjualan" 
                                                data-title="Enter Id Penjualan" 
                                                data-placement="left" 
                                                data-toggle="click" 
                                                data-type="number" 
                                                data-mode="popover" 
                                                data-showbuttons="left" 
                                                class="is-editable" >
                                                <?php echo $data['ID_Penjualan']; ?> 
                                            </span>
                                        </td>
                                    </tr>
                                    <tr  class="td-No_Invoice">
                                        <th class="title"> No Invoice: </th>
                                        <td class="value">
                                            <span  data-value="<?php echo $data['No_Invoice']; ?>" 
                                                data-pk="<?php echo $data['ID_Penjualan'] ?>" 
                                                data-url="<?php print_link("penjualan/editfield/" . urlencode($data['ID_Penjualan'])); ?>" 
                                                data-name="No_Invoice" 
                                                data-title="Enter No Invoice" 
                                                data-placement="left" 
                                                data-toggle="click" 
                                                data-type="text" 
                                                data-mode="popover" 
                                                data-showbuttons="left" 
                                                class="is-editable" >
                                                <?php echo $data['No_Invoice']; ?> 
                                            </span>
                                        </td>
                                    </tr>
                                    <tr  class="td-ID_Pelanggan">
                                        <th class="title"> Id Pelanggan: </th>
                                        <td class="value">
                                            <span  data-value="<?php echo $data['ID_Pelanggan']; ?>" 
                                                data-pk="<?php echo $data['ID_Penjualan'] ?>" 
                                                data-url="<?php print_link("penjualan/editfield/" . urlencode($data['ID_Penjualan'])); ?>" 
                                                data-name="ID_Pelanggan" 
                                                data-title="Enter Id Pelanggan" 
                                                data-placement="left" 
                                                data-toggle="click" 
                                                data-type="number" 
                                                data-mode="popover" 
                                                data-showbuttons="left" 
                                                class="is-editable" >
                                                <?php echo $data['ID_Pelanggan']; ?> 
                                            </span>
                                        </td>
                                    </tr>
                                    <tr  class="td-Tanggal_Penjualan">
                                        <th class="title"> Tanggal Penjualan: </th>
                                        <td class="value">
                                            <span  data-flatpickr="{ enableTime: false, minDate: '', maxDate: ''}" 
                                                data-value="<?php echo $data['Tanggal_Penjualan']; ?>" 
                                                data-pk="<?php echo $data['ID_Penjualan'] ?>" 
                                                data-url="<?php print_link("penjualan/editfield/" . urlencode($data['ID_Penjualan'])); ?>" 
                                                data-name="Tanggal_Penjualan" 
                                                data-title="Enter Tanggal Penjualan" 
                                                data-placement="left" 
                                                data-toggle="click" 
                                                data-type="flatdatetimepicker" 
                                                data-mode="popover" 
                                                data-showbuttons="left" 
                                                class="is-editable" >
                                                <?php echo $data['Tanggal_Penjualan']; ?> 
                                            </span>
                                        </td>
                                    </tr>
                                    <tr  class="td-Total_Penjualan">
                                        <th class="title"> Total Penjualan: </th>
                                        <td class="value">
                                            <span  data-value="<?php echo $data['Total_Penjualan']; ?>" 
                                                data-pk="<?php echo $data['ID_Penjualan'] ?>" 
                                                data-url="<?php print_link("penjualan/editfield/" . urlencode($data['ID_Penjualan'])); ?>" 
                                                data-name="Total_Penjualan" 
                                                data-title="Enter Total Penjualan" 
                                                data-placement="left" 
                                                data-toggle="click" 
                                                data-type="number" 
                                                data-mode="popover" 
                                                data-showbuttons="left" 
                                                class="is-editable" >
                                                <?php echo $data['Total_Penjualan']; ?> 
                                            </span>
                                        </td>
                                    </tr>
                                    <tr  class="td-Ongkos_Kirim">
                                        <th class="title"> Ongkos Kirim: </th>
                                        <td class="value">
                                            <span  data-value="<?php echo $data['Ongkos_Kirim']; ?>" 
                                                data-pk="<?php echo $data['ID_Penjualan'] ?>" 
                                                data-url="<?php print_link("penjualan/editfield/" . urlencode($data['ID_Penjualan'])); ?>" 
                                                data-name="Ongkos_Kirim" 
                                                data-title="Enter Ongkos Kirim" 
                                                data-placement="left" 
                                                data-toggle="click" 
                                                data-type="number" 
                                                data-mode="popover" 
                                                data-showbuttons="left" 
                                                class="is-editable" >
                                                <?php echo $data['Ongkos_Kirim']; ?> 
                                            </span>
                                        </td>
                                    </tr>
                                    <tr  class="td-Total_Pembayaran">
                                        <th class="title"> Total Pembayaran: </th>
                                        <td class="value">
                                            <span  data-value="<?php echo $data['Total_Pembayaran']; ?>" 
                                                data-pk="<?php echo $data['ID_Penjualan'] ?>" 
                                                data-url="<?php print_link("penjualan/editfield/" . urlencode($data['ID_Penjualan'])); ?>" 
                                                data-name="Total_Pembayaran" 
                                                data-title="Enter Total Pembayaran" 
                                                data-placement="left" 
                                                data-toggle="click" 
                                                data-type="number" 
                                                data-mode="popover" 
                                                data-showbuttons="left" 
                                                class="is-editable" >
                                                <?php echo $data['Total_Pembayaran']; ?> 
                                            </span>
                                        </td>
                                    </tr>
                                    <tr  class="td-Metode_Pembayaran">
                                        <th class="title"> Metode Pembayaran: </th>
                                        <td class="value">
                                            <span  data-value="<?php echo $data['Metode_Pembayaran']; ?>" 
                                                data-pk="<?php echo $data['ID_Penjualan'] ?>" 
                                                data-url="<?php print_link("penjualan/editfield/" . urlencode($data['ID_Penjualan'])); ?>" 
                                                data-name="Metode_Pembayaran" 
                                                data-title="Enter Metode Pembayaran" 
                                                data-placement="left" 
                                                data-toggle="click" 
                                                data-type="text" 
                                                data-mode="popover" 
                                                data-showbuttons="left" 
                                                class="is-editable" >
                                                <?php echo $data['Metode_Pembayaran']; ?> 
                                            </span>
                                        </td>
                                    </tr>
                                    <tr  class="td-Bukti_Pembayaran">
                                        <th class="title"> Bukti Pembayaran: </th>
                                        <td class="value"><?php Html :: page_img($data['Bukti_Pembayaran'],400,400,1); ?></td>
                                    </tr>
                                </tbody>
                                <!-- Table Body End -->
                            </table>
                        </div>
                        <div class="p-3 d-flex">
                            <div class="dropup export-btn-holder mx-1">
                                <button class="btn btn-sm btn-primary dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fa fa-save"></i> Export
                                </button>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                    <?php $export_print_link = $this->set_current_page_link(array('format' => 'print')); ?>
                                    <a class="dropdown-item export-link-btn" data-format="print" href="<?php print_link($export_print_link); ?>" target="_blank">
                                        <img src="<?php print_link('assets/images/print.png') ?>" class="mr-2" /> PRINT
                                        </a>
                                        <?php $export_pdf_link = $this->set_current_page_link(array('format' => 'pdf')); ?>
                                        <a class="dropdown-item export-link-btn" data-format="pdf" href="<?php print_link($export_pdf_link); ?>" target="_blank">
                                            <img src="<?php print_link('assets/images/pdf.png') ?>" class="mr-2" /> PDF
                                            </a>
                                            <?php $export_word_link = $this->set_current_page_link(array('format' => 'word')); ?>
                                            <a class="dropdown-item export-link-btn" data-format="word" href="<?php print_link($export_word_link); ?>" target="_blank">
                                                <img src="<?php print_link('assets/images/doc.png') ?>" class="mr-2" /> WORD
                                                </a>
                                                <?php $export_csv_link = $this->set_current_page_link(array('format' => 'csv')); ?>
                                                <a class="dropdown-item export-link-btn" data-format="csv" href="<?php print_link($export_csv_link); ?>" target="_blank">
                                                    <img src="<?php print_link('assets/images/csv.png') ?>" class="mr-2" /> CSV
                                                    </a>
                                                    <?php $export_excel_link = $this->set_current_page_link(array('format' => 'excel')); ?>
                                                    <a class="dropdown-item export-link-btn" data-format="excel" href="<?php print_link($export_excel_link); ?>" target="_blank">
                                                        <img src="<?php print_link('assets/images/xsl.png') ?>" class="mr-2" /> EXCEL
                                                        </a>
                                                    </div>
                                                </div>
                                                <a class="btn btn-sm btn-info"  href="<?php print_link("penjualan/edit/$rec_id"); ?>">
                                                    <i class="fa fa-edit"></i> Edit
                                                </a>
                                                <a class="btn btn-sm btn-danger record-delete-btn mx-1"  href="<?php print_link("penjualan/delete/$rec_id/?csrf_token=$csrf_token&redirect=$current_page"); ?>" data-prompt-msg="Are you sure you want to delete this record?" data-display-style="modal">
                                                    <i class="fa fa-times"></i> Delete
                                                </a>
                                            </div>
                                            <?php
                                            }
                                            else{
                                            ?>
                                            <!-- Empty Record Message -->
                                            <div class="text-muted p-3">
                                                <i class="fa fa-ban"></i> No Record Found
                                            </div>
                                            <?php
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
