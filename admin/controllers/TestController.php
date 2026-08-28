<?php

class TestController extends ListingBaseController
{
    public function checkEditor()
    {
        $this->_template->render();
    }

    public function loadForm()
    {
        $frm = new Form('frmWithEditor');
        $frm->addTextBox(Labels::getLabel('FRM_NAME', $this->siteLangId), 'name');
        $frm->addHtmlEditor(Labels::getLabel('FRM_HTML', $this->siteLangId), 'html');

        $frm->addSubmitButton('', 'btn_submit', Labels::getLabel('BTN_SUBMIT', $this->siteLangId));

        $this->set('frm', $frm);
        $this->set('html', $this->_template->render(false, false, NULL, true));
        $this->_template->render(false, false, 'json-success.php', true, false);
    }

    public function submitForm()
    {
        die(print_r(FatApp::getPostedData(), true));
    }

    public function mpesa ()
    {
        $credentials = base64_encode('GvbSZsfyaBtMIJUZnYoiOQNC0wfW6lLc5JxNtNOwhi1W2MnZ:MmR2DVbh1hCr6aABU04sJOpN7aBWaDusNA9eknEtBkMbQheDMq234q58LPZYBJad');

        echo $credentials;
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, 'https://api.safaricom.et/oauth/v1/generate?grant_type=client_credentials');
        curl_setopt($curl, CURLOPT_HTTPHEADER, ['Authorization: Basic ' . $credentials]); //setting a custom header
        // curl_setopt($curl, CURLOPT_HEADER, false);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);

        // curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, true);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

        echo '<pre>';
        echo $httpCode;
        print_r(curl_error($curl));
        print_r(curl_exec($curl));die;

        if (!$this->response = curl_exec($curl)) {
            $this->error = curl_error($curl);
            if (empty($this->error)) {
				$this->error = Labels::getLabel('ERR_UNABLE_TO_GENERATE_TOKEN', $this->langId);
			}
            return false;
        }
        curl_close($curl);
        return true;
    }

}
