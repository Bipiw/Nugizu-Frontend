<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<div class="js-scrollable table-wrap table-responsive">
    <?php
    $hidePagination = $hidePagination ?? false;
    $arr_flds = array(
        'order_id' => Labels::getLabel('LBL_Order_ID_Date', $siteLangId),
        'op_shop_name' => Labels::getLabel('LBL_SHOP', $siteLangId),
        'totOrders' => Labels::getLabel('LBL_Items', $siteLangId),
        'opshipping_date' => Labels::getLabel('LBL_DELIVERY_DATE', $siteLangId),
        'order_payment_status' => Labels::getLabel('LBL_PAYMENT_STATUS', $siteLangId),
        'totalAmount' => Labels::getLabel('LBL_Total', $siteLangId),
        'action' => '',
    );
    $tableClass = '';
    if (0 < count($orders)) {
        $tableClass = "table-justified";
    }
    $tbl = new HtmlElement('table', array('class' => 'table ' . $tableClass));
    $th = $tbl->appendElement('thead')->appendElement('tr', array('class' => ''));
    foreach ($arr_flds as $val) {
        $e = $th->appendElement('th', array(), $val);
    }

    $sr_no = 0;
    $canCancelOrder = true;
    $canReturnRefund = true;
    foreach ($orders as $sn => $order) {
        $sr_no++;
        $tr = $tbl->appendElement('tr', array('class' => ''));
        $orderDetailUrl = UrlHelper::generateUrl('DeliveryStaff', 'viewOrder', array($order['order_id']));

        if ($order['op_product_type'] == Product::PRODUCT_TYPE_DIGITAL) {
            $canCancelOrder = (in_array($order["op_status_id"], (array) Orders::getBuyerAllowedOrderCancellationStatuses(true)));
            $canReturnRefund = (in_array($order["op_status_id"], (array) Orders::getBuyerAllowedOrderReturnStatuses(true)));
        } else {
            $canCancelOrder = (in_array($order["op_status_id"], (array) Orders::getBuyerAllowedOrderCancellationStatuses()));
            $canReturnRefund = (in_array($order["op_status_id"], (array) Orders::getBuyerAllowedOrderReturnStatuses()));
        }
        $isValidForReview = false;
        if (in_array($order["op_status_id"], SelProdReview::getBuyerAllowedOrderReviewStatuses())) {
            $isValidForReview = true;
        }
        foreach ($arr_flds as $key => $val) {
            $td = $tr->appendElement('td');
            switch ($key) {
                case 'order_id':
                    $txt = $order['order_number'];
                    $txt .= '<br/>' . FatDate::format($order['order_date_added']);
                    $td->appendElement('plaintext', array(), $txt, true);
                    break;
                case 'totalAmount':
                    $totalAmount = $order['totalAmount'] + $order['totalCharges'];
                    $txt = CommonHelper::displayMoneyFormat($totalAmount);
                    $td->appendElement('plaintext', array(), $txt, true);
                    break;
                case 'order_payment_status':
                    $orderStatus = ucwords($order['orderstatus_name']);
                    if (Orders::ORDER_PAYMENT_CANCELLED == $order["order_payment_status"]) {
                        $orderStatus = Labels::getLabel('LBL_CANCELLED', $siteLangId);
                        $labelClass = 'label-danger';
                    } else {
                        $pMethod = '';
                        $paymentMethodCode = Plugin::getAttributesById($order['order_pmethod_id'], 'plugin_code');
                        if (isset($paymentMethodCode) && in_array(strtolower($paymentMethodCode), ['cashondelivery', 'payatstore'])) {
                            if ($orderStatus != $order['plugin_name']) {
                                $orderStatus .= " - " . $order['plugin_name'];
                            }
                        }

                        $labelClass = isset($classArr[$order['orderstatus_color_class']]) ? $classArr[$order['orderstatus_color_class']] : 'badge-info';
                    }

                    $td->appendElement('span', array('class' => 'badge badge-inline ' . $labelClass), $orderStatus . '<br>', true);
                    break;
                case 'opshipping_date':
                    $txt = FatDate::format($order[$key]);
                    $txt .= '<br>(' . date('H:i', strtotime($order['opshipping_time_slot_from'])) . ' - ' . date('H:i', strtotime($order['opshipping_time_slot_to'])) . ')';
                    $td->appendElement('plaintext', array(), $txt, true);
                    break;
                case 'action':
                    break;
                default:
                    $td->appendElement('plaintext', array(), $order[$key], true);
                    break;
            }
        }
    }
    echo $tbl->getHtml();
    if (count($orders) == 0) {
        $message = Labels::getLabel('LBL_No_Records_Found', $siteLangId);
        $this->includeTemplate('_partial/no-record-found.php', array('siteLangId' => $siteLangId, 'message' => $message));
    } ?>
</div>
<?php
if ($hidePagination) {
    $postedData['page'] = $page;
    echo FatUtility::createHiddenFormFromData($postedData, array('name' => 'frmRecordSearchPaging'));
    $pagingArr = array('pageCount' => $pageCount, 'page' => $page, 'recordCount' => $recordCount, 'callBackJsFunc' => 'goToSearchPage');
    $this->includeTemplate('_partial/pagination.php', $pagingArr, false);
}
