<style>
    /*  */

    input[type=radio].radio-button {
        display: none;
    }
    input[type=radio] + img{
        cursor:pointer;
        border: 2px solid transparent;
        opacity: 0.5;
        transition: all .5s ease-in-out;
    }
    input[type=radio]:checked + img {
        border: 2px solid #2ecc71;
        opacity: 1.0;
    }
    img.radio-image {
        height: 100px;
        width: 100px;
    }

    /*  */
    .step {
      display: none;
    }
    .step.active {
      display: block;
    }
    .step-indicators {
      display: flex;
      justify-content: space-between;
      margin-bottom: 20px;
    }
    .step-indicators .indicator {
      width: 25%;
      text-align: center;
      padding: 10px;
      background: #f1f1f1;
      border-radius: 4px;
    }
    .step-indicators .indicator.active {
      background: #007bff;
      color: #fff;
      font-weight: bold;
    }
  </style>
<div class="container">
    

    <!-- Step Indicators -->
    <div class="step-indicators mb-4">
      <div class="indicator active">Etape 1</div>
      <div class="indicator">Etape 2</div>
      <div class="indicator">Etape 3</div>
      <div class="indicator">Etape 4</div>
    </div>

    <!--  -->

    <form id="wizardForm">

        <!-- <input type="hidden" name="service" value="cni"/> -->
        <!-- Step 1 -->
        <!-- <div class="step ">
            <h4>Sélectionnez un pays</h4>
            <div class="form-group">
            <select class="form-control" id="diaspora-country" name="pays">
                    <option value=0 disabled>Sélectionner</option>
                    <option selected value="CI">Côte d'Ivoire</option>
                    <option value="BF">Burkina Faso</option>
                    <option value="BJ">Benin</option>
                    <option value="ML">Mali</option>
                    <option value="SN">Sénégal</option>
                    <option value="TG">Togo</option>
                </select>
            </div>
            <div class="form-group row justify-content-end">
                <div class="col-12 col-md-4">
                    <button type="button" class="btn btn-primary next-btn float-right btn-block">Suivant</button>
                </div>
            </div>
        </div> -->

        <!-- Step 2 -->
        <div class="step active">
            <!-- <h4>Sélectionnez un moyen de paiement</h4> -->
            <div class="form-group d-flex justify-content-center" >
                
                <div class=" custom-radio col-auto col-md-4 text-center" id="input-mobile-money">
                    <label>
                        <div class="text-center">
                            <input type="radio" name="moyen_paiement" value="mobile-money" checked="checked">
                        </div>
                        <img src="<?php echo base_url();?>assets/img/mobile_money.png" style="width:auto; height:100px">
                        <!-- <h3 class="text-center">Mobile Money</h3> -->
                    </label>
                </div>
                    
                <div class=" custom-radio col-auto col-md-4 text-center" id="input-wallet">
                    <label>
                        <div class="text-center">
                            <input type="radio" name="moyen_paiement"  value="wallet">
                        </div>
                        <img src="<?php echo base_url();?>assets/img/wave-logo.jpg" style="width:auto; height:100px">
                        <h3 class="text-center">Wallet</h3>
                    </label>
                </div>
                    
                <div class=" custom-radio col-auto col-md-4 text-center" id="input-visa">
                    <label>
                        <div class="text-center">
                            <input type="radio" name="moyen_paiement" value="visa">

                        </div>
                        <img src="<?php echo base_url();?>assets/img/visa.png" style="width:auto; height:100px">
                    <!-- <h3 class="text-center" >Visa</h3> -->
                    </label>
                </div>
                
            </div>

            <div class="row" id="visa_infos" style="display:none">
                <div  class="col-12">
                    <div class="text-left mb-4">
                        <h6 style="font-weight: bold;">Informations</h6>
                        <span class="d-block">Pour effectuer un paiement par carte visa merci de vous assurer que votre carte est:</span>
                    </div>
                    <div class="text-left mb-4" style="width: 100%">
                        <!-- <h6 style="font-weight: bold;">Pièces à fournir: </h6> -->
                        <ul class="d-block">
                            <li>3D secure </li>
                            <li>VISA ou Mastercard</li>
                            <li>avoir votre téléphone a proximité pour validation</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="form-group row justify-content-between">
                <div class="col-12 col-md-4">
                    <button type="button" class="btn btn-secondary prev-btn btn-block">Précédent</button>
                </div>
                <div class="col-12 col-md-4">
                    <button type="button" id="btn-visa-validation" class="btn btn-primary next-btn float-right btn-block">Suivant</button>
                </div>
            </div>
        </div>

        <!-- Step 3 -->
        <div class="step">
            <h4>Selectionnez un opérateur</h4>
            <div id="CIV" class="form-group pays">
                <div class="row justify-content-center mobile-money" id="mobile-money">
                    <div class="col-xs-6 col-sm-4 col-md-3 text-center">
                        <label for="MoovCI" title="">
                            <input type="radio" id="MoovCI" class="radio-button" name="operateur"  value="Moov" >
                            <img src="https://dev.sycapay.com/images/flooz.png" class="radio-image" style="width:200px;height:auto;" alt="">  
                        </label>
                    </div>
                    <div class="col-xs-6 col-sm-4 col-md-3 text-center">
                        <label for="OrangeMoneyCI" title="">
                            <input type="radio" id="OrangeMoneyCI" class="radio-button" name="operateur"  value="OrangeMoney" >
                            <img src="https://dev.sycapay.com/images/orange.jpg" class="radio-image" style="width:200px;height:auto;" alt="">  
                        </label>
                    </div>
                    <div class="col-xs-6 col-sm-4 col-md-3 text-center">
                        <label for="MtnCI" title="">
                            <input type="radio" id="MtnCI" class="radio-button" name="operateur"  value="Mtn" >
                            <img src="https://dev.sycapay.com/images/mtn.png" class="radio-image" style="width:200px;height:auto;" alt="">  
                        </label>
                    </div>
                    
                </div>

                <div class="row justify-content-center wallet" id="wallet">
                    <div class="col-xs-6 col-sm-4 col-md-3 text-center">
                        <label for="WaveCI" title="">
                            <input type="radio" id="WaveCI" class="radio-button" name="operateur"  value="Wave" >
                            <img src="<?php echo base_url()?>assets/img/logo/wave.jpg" class="radio-image" style="width:200px;height:auto;" alt="">  
                        </label>
                    </div>
                </div>
            </div>
            
            <div id="BFA" class="form-group pays">
                <div class="row justify-content-center mobile-money" id="">
                    <!-- <div class="col-xs-6 col-sm-4 col-md-3 text-center">
                        <label for="MoovBF" title="">
                            <input type="radio" id="MoovBF" class="radio-button" name="operateur"  value="Moov">
                            <img src="https://dev.sycapay.com/images/flooz.png" class="radio-image" style="width:200px;height:auto;" alt="">  
                        </label>
                    </div> -->
                    <div class="col-xs-6 col-sm-4 col-md-3 text-center">
                        <label for="OrangeMoneyBF" title="">
                            <input type="radio" id="OrangeMoneyBF" class="radio-button" name="operateur"  value="Orange" >
                            <img src="https://dev.sycapay.com/images/orange.jpg" class="radio-image" style="width:200px;height:auto;" alt="">  
                        </label>
                    </div>
                </div>
                <div class="row justify-content-center wallet" id="">
                    <div class="col-xs-6 col-sm-4 col-md-3 text-center">
                        <label for="CorisBankBF" title="">
                            <input type="radio" id="CorisBankBF" class="radio-button" name="operateur"  value="Coris" >
                            <img src="<?php echo base_url()?>assets/img/logo/coris-bank.png" class="radio-image" style="width:200px;height:auto;" alt="">  
                        </label>
                    </div>
                </div>
            </div>

            <div id="BEN" class="form-group pays">
                <div class="row justify-content-center mobile-money" id="">
                    <div class="col-xs-6 col-sm-4 col-md-3 text-center">
                        <label for="MtnBJ" title="">
                            <input type="radio" id="MtnBJ" class="radio-button" name="operateur"  value="Mtn" >
                            <img src="https://dev.sycapay.com/images/mtn.png" class="radio-image" style="width:200px;height:auto;" alt="">  
                        </label>
                    </div>
                </div>
                <div class="row justify-content-center wallet" id="">
                    <div class="col-xs-6 col-sm-4 col-md-3 text-center">
                        <label for="CeltiisBJ" title="">
                            <input type="radio" id="CeltiisBJ" class="radio-button" name="operateur"  value="Celtiis" >
                            <img src="<?php echo base_url()?>assets/img/logo/celtiis.png" class="radio-image" style="width:200px;height:auto;" alt="">  
                        </label>
                    </div>
                </div>
            </div>
            <div id="MLI" class="form-group pays">
                <div class="row justify-content-center mobile-money" id="">
                    <div class="col-xs-6 col-sm-4 col-md-3 text-center">
                        <label for="MoovML" title="">
                            <input type="radio" id="MoovML" class="radio-button" name="operateur"  value="Moov" >
                            <img src="https://dev.sycapay.com/images/flooz.png" class="radio-image" style="width:200px;height:auto;" alt="">  
                        </label>
                    </div>
                    <div class="col-xs-6 col-sm-4 col-md-3 text-center">
                        <label for="OrangeMoneyML" title="">
                            <input type="radio" id="OrangeMoneyML" class="radio-button" name="operateur"  value="Orange" >
                            <img src="https://dev.sycapay.com/images/orange.jpg" class="radio-image" style="width:200px;height:auto;" alt="">  
                        </label>
                    </div>
                </div>
                <div class="row justify-content-center wallet" id="">
                    <div class="col-xs-6 col-sm-4 col-md-3 text-center">
                        <label for="Samamoney" title="">
                            <input type="radio" id="Samamoney" class="radio-button" name="operateur"  value="Samamoney" >
                            <img src="<?php echo base_url()?>assets/img/logo/samamoney.jpg" class="radio-image" style="width:200px;height:auto;" alt="">  
                        </label>
                    </div>
                </div>
            </div>
            <div id="SEN" class="form-group pays">
                <div class="row justify-content-center mobile-money" id="">
                    <div class="col-xs-6 col-sm-4 col-md-3 text-center">
                        <label for="OrangeMoneySN" title="">
                            <input type="radio" id="OrangeMoneySN" class="radio-button" name="operateur"  value="Orange" >
                            <img src="https://dev.sycapay.com/images/orange.jpg" class="radio-image" style="width:200px;height:auto;" alt="">  
                        </label>
                    </div>
                </div>
                <div class="row justify-content-center wallet" id="">
                    <div class="col-xs-6 col-sm-4 col-md-3 text-center">
                        <label for="WaveSN" title="">
                            <input type="radio" id="WaveSN" class="radio-button" name="operateur"  value="Wave" >
                            <img src="<?php echo base_url()?>assets/img/logo/wave.jpg" class="radio-image" style="width:200px;height:auto;" alt="">  
                        </label>
                    </div>
                    <!-- <div class="col-xs-6 col-sm-4 col-md-3 text-center">
                        <label for="FreeMoneySN" title="">
                            <input type="radio" id="FreeMoneySN" class="radio-button" name="operateur"  value="FreeMoney">
                            <img src="<?php #echo base_url()?>assets/img/logo/free-money.png" class="radio-image" style="width:200px;height:auto;" alt="">  
                        </label>
                    </div> -->
                </div>
            </div>
            <div id="TGO" class="form-group pays">
                <div class="row justify-content-center mobile-money" id="">
                    <div class="col-xs-6 col-sm-4 col-md-3 text-center">
                        <label for="TogoCel" title="">
                            <input type="radio" id="TogoCel" class="radio-button" name="operateur"  value="TogoCel" >
                            <img src="<?php echo base_url()?>assets/img/logo/togocel.png" class="radio-image" style="width:200px;height:auto;" alt="">  
                        </label>
                    </div>
                    <div class="col-xs-6 col-sm-4 col-md-3 text-center">
                        <label for="MoovTG" title="">
                            <input type="radio" id="MoovTG" class="radio-button" name="operateur"  value="Moov">
                            <img src="https://dev.sycapay.com/images/flooz.jpg" class="radio-image" style="width:200px;height:auto;" alt="">  
                        </label>
                    </div>
                </div>
                <div class="row justify-content-center wallet" id="">
                    <div class="col-xs-12 col-sm-12 col-md-12 text-center">
                        <div class="jumbotron">
                            <h1 class="display-4">Aucune Wallet disponible pour le Togo</h1>
                            <p class="lead">Veuillez choisir un operateur disponible dans un pays</p>
                        </div>
                    </div>
                    
                </div>
            </div>

            <div id="visa-input" class="form-group pays">
                <div class="row justify-content-center visa" id="">
                    <div class="col-xs-6 col-sm-4 col-md-3 text-center">
                        <label for="visa" title="">
                            <input type="radio" id="visa" class="radio-button" name="operateur"  value="visa" >
                            <img src="<?php echo base_url()?>assets/img/visa.png" class="radio-image" style="width:200px;height:auto;" alt="">  
                        </label>
                    </div>
                </div>
            </div>
            <div class="form-group row justify-content-between" >
                <div class="col-12 col-md-4">
                    <button type="button" class="btn btn-secondary prev-btn btn-block">Précédent</button>
                </div>
                <div class="col-12 col-md-4">
                    <button type="button" id="trigger-visa" class="btn btn-primary next-btn float-right btn-block">Suivant</button>
                </div>
            </div>
            
        </div>

        <!-- Step 3 -->
        <div class="step">
            <h4>Téléphone  </h4>
            <div class="form-group">
                <!-- <label for="username">Telephone:</label> -->
                <input type="text" class="form-control" id="input-telephone" name="telephone" required placeholder="Entrez votre numero de telephone">
            </div>
            <div class="form-group" id="otp-field" style="display:none">
                <!-- <span id="otp-bfa" class="text-danger">Veuillez composer le *144*4*6*montant#</span> -->
                <label for="input-otp" class="text-danger font-weight-bold">Veuillez composer le *144*4*6*montant# pour obtenir un code otp</label>
                <input type="text" class="form-control" id="input-otp" name="otp" placeholder="Entrez votre code otp">
                <span class="text-danger font-weight-bold"> Montant: <span id="montant-otp">5000</span> </span>
            </div>
            <div class="form-group row justify-content-between">
                <div class="col-12 col-md-4">
                    <button type="button" class="btn btn-secondary prev-btn btn-block">Précédent</button>
                </div>
                <div class="col-12 col-md-4">
                    <button type="button" class="btn btn-primary next-btn float-right btn-block">Suivant</button>
                </div>
            </div>
        </div>

        <!-- Step 4 -->
        <div class="step">
            <h4>Confirmation</h4>
            <p>Veuillez svp valider la transaction </p>
            <div class="form-group row justify-content-between">
                <div class="col-12 col-md-4">
                    <button type="button" class="btn btn-secondary prev-btn btn-block">Précédent</button>
                
                </div>
                <div class="col-12 col-md-4">
                    <button type="submit" class="btn btn-success float-right btn-block">Valider</button>
                
                </div>
            </div>
        </div>

    </form>
  </div>