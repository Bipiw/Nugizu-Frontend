<?php
class DeliveryStaffController extends DeliveryStaffBaseController
{
    public function __construct($action)
    {
        parent::__construct($action);
    }

    public function index()
    {
        FatApp::redirectUser(UrlHelper::generateUrl('Account', 'profileInfo'));
        $this->_template->render();
    }
}
