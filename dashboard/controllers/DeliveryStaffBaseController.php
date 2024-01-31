<?php
class DeliveryStaffBaseController extends LoggedUserController
{
    public function __construct($action)
    {
        parent::__construct($action);
        if (!User::isDeliveryStaff()) {
            LibHelper::exitWithError(Labels::getLabel("LBL_UNAUTHORISED_ACCESS", $this->siteLangId), false, true);
            FatApp::redirectUser(UrlHelper::generateUrl('account'));
        }
        $_SESSION[UserAuthentication::SESSION_ELEMENT_NAME]['activeTab'] = 'D';        
    }
}
