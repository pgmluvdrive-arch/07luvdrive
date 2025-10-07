// Global Object เพื่อเก็บข้อมูลที่อยู่ทั้งหมด
let addressData = {
    provinces: [],
    amphures: [],
    districts: [],
    zipcodes: []
};

let searchPartnerTomSelect;
let searchBrandTomSelect;
let searchCarModelTomSelect;

// ฟังก์ชันส่วนกลางที่ใช้ดึงข้อมูลที่อยู่ทั้งหมด
function loadAddressData() {
    return $.when(
        $.getJSON(baseUrl_root + "/luvdrive-api/province/" + lang),
        $.getJSON(baseUrl_root + "/luvdrive-api/amphur/" + lang),
        $.getJSON(baseUrl_root + "/luvdrive-api/district/" + lang),
    ).done(function(provinces, amphures, districts, zipcodes) {
        addressData.provinces = provinces[0];
        addressData.amphures = amphures[0];
        addressData.districts = districts[0];
    }).fail(function() {
        console.error("Failed to load address data from API.");
    });
}

// โค้ดที่ทำงานเมื่อหน้าเว็บโหลดเสร็จ
$(document).ready(function() {
  if ($('#province').length) {
    // โหลดข้อมูลที่อยู่ทั้งหมดก่อน
    loadAddressData().done(function() {
        // เมื่อข้อมูลพร้อม ให้เซ็ตอัพ Tom Select ทั่วไป
        $('select.tom-select-general').each(function() {
            if (!this.tomselect) {
                new TomSelect(this, {
                    theme: "bootstrap4",
                    plugins: ['dropdown_input'],
                    highlight: false,
                    allowEmptyOption: true,
                    dataAttr: 'data-'
                });
            }
        });
    });
    } else {
      // หากไม่มี id="province" ก็ให้เซ็ตอัพ Tom Select ทั่วไปเลย
      $('select.tom-select-general').each(function() {
          if (!this.tomselect) {
              new TomSelect(this, {
                  theme: "bootstrap4",
                  plugins: ['dropdown_input'],
                  highlight: false,
                  allowEmptyOption: true,
                  dataAttr: 'data-'
              });
          }
      });
    }
});

function setupGeneralTomSelect(selector, options = {}) {
  // ดึง DOM element ออกมาจาก jQuery selector
  const element = $(selector)[0];

  // ตรวจสอบว่า element มีอยู่จริง และยังไม่ถูกแปลงเป็น Tom Select มาก่อน
  if (element && !element.tomselect) {
      // กำหนด plugins พื้นฐาน
      const plugins = ['dropdown_input'];

      // ถ้า <select> เป็นแบบ multiple ให้เพิ่ม plugin 'remove_button'
      if ($(element).prop('multiple')) {
          plugins.push('remove_button');
      }

      // รวมค่า options ที่ตั้งไว้เป็นพื้นฐาน กับค่าที่ส่งเข้ามาใหม่
      const finalOptions = {
          theme: "bootstrap5", // ใช้ธีมสำหรับ Bootstrap 5
          plugins: plugins,
          highlight: false,
          allowEmptyOption: true,
          dataAttr: 'data-',
          ...options // options ที่ส่งเข้ามา (เช่น dropdownParent) จะเขียนทับค่า default
      };
      
      // สร้าง Tom Select instance
      new TomSelect(element, finalOptions);
  }
}

function setupAddressTomSelect(selector, data, type, initialValue = null) {
  const element = $(selector);
    
  // หากเป็นรหัสไปรษณีย์ ให้จัดการกับ input field แทน
  if((type === 'postcode')||(type === 'tax_postcode')) {
      const postcode = data.length > 0 ? data[0].postcode : '';

      if((type === 'postcode'))
        $('#postcode').val(postcode);
      else
        $('#tax_postcode').val(postcode);
      return;
  }

  // ทำลาย Tom Select ตัวเดิม หากมี
  if (element[0].tomselect) {
      element[0].tomselect.destroy();
  }

  // ลบ option เดิมทั้งหมดออก
  element.empty();

  element.append(`<option value="">-เลือก${type === 'province' ? 'จังหวัด' : type === 'amphur' ? 'อำเภอ' : 'ตำบล'}-</option>`);

  $.each(data, function(key, item) {
      let value = '';
      let text = '';

      if (type === 'province') {
          value = item.id_province;
          text = item.province_name;
      } else if (type === 'amphur') {
          value = item.amphur_id;
          text = item.amphur_name;
      } else if (type === 'district') {
          value = item.district_id;
          text = item.district_name;
      }
      
      element.append(`<option value="${value}">${text}</option>`);
  });

  new TomSelect(element[0], {
      theme: "bootstrap4",
      plugins: ['dropdown_input'],
      items: initialValue ? [initialValue] : [],
      highlight: false,
      allowEmptyOption: true,
      dataAttr: 'data-'
  });
}

function getOrCreateTomSelect(selector, options) {
  const element = $(selector)[0];
  if (!element) return null;
  if (element.tomselect) {
      return element.tomselect;
  }
  const finalOptions = { ...options };
  if (!finalOptions.placeholder) {
      const placeholderText = $(element).find('option[value=""]').text();
      if (placeholderText) {
          finalOptions.placeholder = placeholderText;
      }
  }
  return new TomSelect(element, finalOptions);
}

function linkTomSelects(parentTomSelect, childTomSelect, urlTemplate, extraParentTomSelect = null) {
    if (!parentTomSelect || !childTomSelect) return;

    parentTomSelect.on('change', function(parentId) {
        childTomSelect.clear();
        childTomSelect.clearOptions();
        childTomSelect.disable();
        childTomSelect.addOption({ value: '', text: 'กำลังโหลดข้อมูล...' });

        if (!parentId) {
            childTomSelect.addOption({ value: '', text: 'กรุณาเลือกข้อมูลหลักก่อน...' });
            return;
        }

        // 1. สร้าง URL
        let finalUrl = urlTemplate.replace('{id}', parentId);

        // 2. ดึงค่า ID ของรุ่นรถยนต์จาก parentTomSelect
        let id_car_model_value = '';
        if (urlTemplate.includes('car-license') && extraParentTomSelect) {
            const selectedOption = $(`#move_branch option[value="${parentId}"]`);
            id_car_model_value = selectedOption.data('id_car_model');
            
            // เพิ่ม id_car_model ไปใน URL
            finalUrl = finalUrl.replace('{id_car_model}', id_car_model_value);
        }

        $.getJSON(finalUrl, function(data) {
            const formattedData = data.map(item => {
                if (urlTemplate.includes('car-model')) {
                    return { value: item.id_car_model, text: item.car_model_title };
                } else if (urlTemplate.includes('car-license')) {
                    try {
                        const licenseInfo = JSON.parse(item.car_license);
                        if (licenseInfo && licenseInfo.car_license) {
                            const licenseText = licenseInfo.car_license.trim();
                            return { value: item.id_car, text: licenseText };
                        }
                    } catch (e) {
                        console.error("Could not parse car_license JSON:", item.car_license);
                        return null;
                    }
                } else {
                    return { value: item.id, text: item.name_th };
                }
            }).filter(item => item !== null);

            childTomSelect.enable();
            childTomSelect.clearOptions();
            childTomSelect.addOption({ value: '', text: 'กรุณาเลือก...' });
            childTomSelect.addOption(formattedData);
        }).fail(function() {
            childTomSelect.clearOptions();
            childTomSelect.addOption({ value: '', text: 'ไม่สามารถโหลดข้อมูลได้' });
        });
    });
}

// --- ฟังก์ชันหลักสำหรับจัดการ TomSelects ของรถ ---
// ฟังก์ชันนี้รับ ID ของ dropdown แต่ละตัวเป็นพารามิเตอร์
function initializeCarSelection(brandId, modelId, licenseId) {
  const tomSelectOptions = {
      theme: "bootstrap4",
      create: false,
      maxItems: 1,
      closeAfterSelect: true,
      plugins: ['dropdown_input'],
      highlight: false,
      allowEmptyOption: true ,
      dataAttr: 'data-'
  };

  const brandTomSelect = getOrCreateTomSelect(brandId, tomSelectOptions);
  const modelTomSelect = getOrCreateTomSelect(modelId, tomSelectOptions);
  const licenseTomSelect = getOrCreateTomSelect(licenseId, tomSelectOptions);

  // URL สำหรับเรียกข้อมูลรุ่นรถยนต์
  const apiUrlForModels = ApiConfig.getCarModelsUrl(baseUrl_root, lang, id_branch);
  // URL สำหรับเรียกข้อมูลทะเบียนรถยนต์
  const apiUrlForLicenses = ApiConfig.getCarLicensesUrl(baseUrl_root, lang, id_branch);
  
  // ลิงก์ Tom Select ของ ยี่ห้อรถ (brand) กับ รุ่นรถ (model)
  linkTomSelects(brandTomSelect, modelTomSelect, apiUrlForModels);

  // ลิงก์ Tom Select ของ รุ่นรถ (model) กับ ทะเบียนรถ (license)
  // โดยส่ง Tom Select ของรุ่นรถไปเป็นพารามิเตอร์เพิ่มเติม
  linkTomSelects(modelTomSelect, licenseTomSelect, apiUrlForLicenses, brandTomSelect);
}

function initTomSelectInModal(modalElement) {
  if (!modalElement || !modalElement.length) {
    return; // ออกจากฟังก์ชันถ้าไม่มี Modal Element
  }

  const tomSelectOptions = {
    theme: "bootstrap4",
    create: false,
    maxItems: 1,
    closeAfterSelect: true,
    plugins: ['dropdown_input'],
    highlight: false,
    dataAttr: 'data-'
  };

  modalElement.find('select').each(function() {
    if (!this.tomselect) {
      new TomSelect(this, tomSelectOptions);
    }
  });


  const brandTomSelect = modalElement.find('#id_brand')[0]?.tomselect;
  const modelTomSelect = modalElement.find('#id_car_model')[0]?.tomselect;
  const licenseTomSelect = modalElement.find('#car_license')[0]?.tomselect;

  const apiUrlForModels = ApiConfig.getCarModelsUrl(baseUrl_root, lang, id_branch);

  const modalType = modalElement.find('.modal.show').attr('data-type');
  let typeParam = '';
  if (modalType === 'price-calculation') {
      typeParam = 'price-calculation';
  }

  const apiUrlForLicenses = ApiConfig.getCarLicensesUrl(baseUrl_root, lang, id_branch) + `&type=${typeParam}`;

  // โค้ดส่วนที่ต้องการทำงานต่อ
  if (brandTomSelect && modelTomSelect) {
      linkTomSelects(brandTomSelect, modelTomSelect, apiUrlForModels);
  }

  if (modelTomSelect && licenseTomSelect) {
      linkTomSelects(modelTomSelect, licenseTomSelect, apiUrlForLicenses);
  }
}

function destroyTomSelectInModal(modalElement) {
  if (!modalElement || !modalElement.length) {
    return;
  }
  modalElement.find('select').each(function() {
    if (this.tomselect) {
      this.tomselect.destroy();
    }
  });
}

function updateLicensesByBranchAndModel(branchId, carModelId, licenseTomSelect) {
  // Clear and disable the license select while loading
  licenseTomSelect.clear(true);
  licenseTomSelect.clearOptions();
  licenseTomSelect.disable();

  if (!branchId || !carModelId) {
      // Handle case where either branch or car model is not selected
      licenseTomSelect.addOption({ value: '', text: 'กรุณาเลือกสาขาหรือรุ่นรถยนต์ก่อน' });
      licenseTomSelect.enable();
      return;
  }

  // 1. Get the URL Template from ApiConfig
  const urlTemplate = ApiConfig.getCarLicensesUrl(baseUrl_root, lang, branchId);

  // 2. Replace the {id} with the car model ID
  const finalUrl = urlTemplate.replace('{id}', carModelId);

  // Call API using Fetch to get the data
  fetch(finalUrl)
      .then(response => {
          if (!response.ok) {
              throw new Error('Network response was not ok');
          }
          return response.json();
      })
      .then(data => {
          data.forEach(item => {
              try {
                  const licenseInfo = JSON.parse(item.car_license);
                  if (licenseInfo && licenseInfo.car_license) {
                      const licenseText = licenseInfo.car_license.trim();
                      licenseTomSelect.addOption({
                          value: item.id_car,
                          text: licenseText,
                      });
                  }
              } catch (e) {
                  console.error("Could not parse car_license JSON:", item.car_license);
              }
          });
          
          // Re-enable and refresh the Tom Select
          licenseTomSelect.enable();
          licenseTomSelect.refreshOptions(true);
      })
      .catch(error => {
          console.error('Error fetching licenses:', error);
          licenseTomSelect.addOption({ value: '', text: 'ไม่สามารถโหลดข้อมูลได้' });
          licenseTomSelect.enable();
      });
}

/**
 * แปลงรูปแบบวันที่จาก dd/mm/YYYY เป็น YYYY-mm-dd
 * @param {string} dateString - วันที่ในรูปแบบ dd/mm/YYYY
 * @returns {string|null} - วันที่ในรูปแบบ YYYY-mm-dd หรือ null ถ้าแปลงไม่ได้
 */
function convertToIsoDate(dateString) {
    if (!dateString) return null;
    const parts = dateString.split('/');
    if (parts.length === 3) {
        // parts[0] = dd, parts[1] = mm, parts[2] = YYYY
        return `${parts[2]}-${parts[1]}-${parts[0]}`;
    }
    return null;
}

/**
 * ดึงค่าจากช่องค้นหาทั้งหมดและคืนค่าเป็น Object
 * @returns {object} Object ที่มีค่าจากช่องค้นหาทั้งหมด
 */
function getFilters() {
  const filters = {};

  // Get value from Daterangepicker
  const dateRangeValue = $('#reportrange').val();
  if (dateRangeValue) {
      const dates = dateRangeValue.split(' - ');
      if (dates.length === 2) {
          filters.search_start_booking_date = convertToIsoDate(dates[0]);
          filters.search_end_booking_date = convertToIsoDate(dates[1]);
      }
  }

  // Get value from regular input fields
  filters.search_car = $('input[name="search_car"]').val() || '';
  filters.search_booking_code_partner = $('input[name="search_booking_code_partner"]').val() || '';

  // Get values from Tom Selects directly from the DOM
  filters.search_partner = $('#search_partner').val() || '';
  filters.search_by_brand = $('#search_id_brand').val() || '';
  filters.search_by_car_model = $('#search_id_car_model').val() || '';

  return filters;
}

/**
 * ตั้งค่าให้กับช่องค้นหาตามค่าที่กำหนด
 * @param {object} filters Object ที่มีค่าจากช่องค้นหา
 */
function setFilters(filters) {
    // ตั้งค่า Tom Selects
    if (filters.search_partner) {
        window.searchPartnerTomSelect.setValue(filters.search_partner);
    }
    if (filters.search_by_brand) {
        window.searchBrandTomSelect.setValue(filters.search_by_brand);
    }
    // สำหรับรุ่นรถยนต์ ต้องจัดการการโหลดแบบ dependent dropdown
    if (filters.search_by_brand && filters.search_by_car_model) {
        // ... โหลดรุ่นรถยนต์ตามยี่ห้อ แล้วค่อย setValue() ให้รุ่นรถยนต์ ...
    }
    
    // ตั้งค่า input ทั่วไป
    $('input[name="search_car"]').val(filters.search_car || '');
    $('input[name="search_booking_code_partner"]').val(filters.search_booking_code_partner || '');

    // ตั้งค่า Daterangepicker
    if (filters.search_start_booking_date && filters.search_end_booking_date) {
        const formattedDateRange = `${convertToDmyDate(filters.search_start_booking_date)} - ${convertToDmyDate(filters.search_end_booking_date)}`;
        $('#reportrange').val(formattedDateRange);
    }
}

function getRedirectUrlWithFilters() {
  // 1. Get all filter values using the dedicated getFilters() function.
  const filters = getFilters();

  // 2. Create the URL parameters from the filter object.
  const searchParams = new URLSearchParams(filters);

  // 3. Construct and return the full redirect URL.
  return `${window.location.pathname}?${searchParams.toString()}`;
}


function CarLicenceInfo(id_car)
{
  const url = `${baseUrl_root}/luvdrive-api/car-license/${lang}?id_car=${id_car}`;
  $.getJSON(url, function(data) {
    // โค้ดส่วนนี้จะทำงานเมื่อดึงข้อมูลสำเร็จ
    //console.log('ข้อมูลที่ได้รับ:', data);
    const carInsuranceInfo = JSON.parse(data.car_insurance);
    $('#id_model_type').val(data.id_model_type);
    $('#car_generation').val(data.car_generation);
    $('#car_color').val(data.car_color);
    $('#car_body_number').val(carInsuranceInfo.car_body_number);
    $('#car_machine_number').val(carInsuranceInfo.car_machine_number);
    $('.text-car-color').html(data.car_color);
    $('.text-car-body-number').html(carInsuranceInfo.car_body_number);
    $('.text-car-machine-number').html(carInsuranceInfo.car_machine_number);

    // คุณสามารถนำข้อมูลไปใช้งานต่อได้
    // เช่น การแสดงผลบนหน้าเว็บ
  }).fail(function(jqxhr, textStatus, error) {
      // โค้ดส่วนนี้จะทำงานเมื่อเกิดข้อผิดพลาด
      const err = textStatus + ", " + error;
      console.error("เกิดข้อผิดพลาดในการดึงข้อมูล:", err);
  });
}

function getLocation() {
  if (navigator.geolocation) 
  {
    navigator.geolocation.getCurrentPosition(showPosition);

  } else { 
      console.log('error');
  }
}

function animateDiv (chart_type) {
  $('.serach-'+chart_type+' .inner').toggleClass('visible');
  $('.serach-'+chart_type+' .inner').animate({
    width: 'toggle',
  },350);
}

function search_date(chart_type){
  $('input[name="daterange"]').daterangepicker({
      opens: 'left',
      locale: {
          format: 'DD/MM/YYYY'
      }
  }, function(start, end, label) {
    $('#start_date_'+chart_type).val(start.format('YYYY-MM-DD'));
    $('#end_date_'+chart_type).val(end.format('YYYY-MM-DD'));
  });
}

function month_short_thai(date_data)
{
  var m = ["","ม.ค.","ก.พ.","มี.ค.","เม.ย.","พ.ค.","มิ.ย","ก.ค.","ส.ค.","ก.ย.","ต.ค.","พ.ย.","ธ.ค."];
  var dx_date_data = date_data.split('-');
  var dt_date_data = dx_date_data[2]+' '+m[parseInt(dx_date_data[1])]+' '+(parseInt(dx_date_data[0]));

  return dt_date_data;
}

function showPosition(position) {
  $('#latitude').val(position.coords.latitude);
  $('#longitude').val(position.coords.longitude);
}

function notify_message(message, message_type='', disable_button=''){
  var csrf = $('meta[name="csrf-token"]').attr('content');
  
  $.ajax({
    type: 'post',
    url: baseUrl+'/notify-message/'+lang+'/'+id_branch,
    data: {'_token': csrf, message: message, message_type:message_type, disable_button:disable_button},
    success: function(res){
      $('#modal-data').html( res );
      $('#modal-data .modal').modal({backdrop: 'static',keyboard: false});
      $('.overlay').hide();

      $(".modal").on("shown.bs.modal", function () {
        if ($(".modal-backdrop").length > 1) {
            $(".modal-backdrop").not(':first').remove();
        }
      });
    }
  });
}
function autoComplete(variable)
{
  var input = document.getElementById(variable);
  autocomplete({
      input: input,
      fetch: function(text, update) {
          text = text.toLowerCase();
          $.ajax({
        type:'post',
        dataType:'json',
        url: baseUrl+'/customer-data/'+lang+'/'+id_branch,
        data: {'_token': csrf, search_data:text, search_type:$('#'+variable).data('search_type')},
        success: function( res ) {
          var data_search = [];

          $.each(res.data_customer, function(i, v) {            
            items = {}
            items['title'] = v.title;
            items['label'] = v.name+' '+v.lastname;
            items['id_customer'] = v.id_customer;
            items['id_card'] = v.id_card;
            items['driver_license'] = v.driver_license;
            items['name']= v.name;
            items['lastname']= v.lastname;
            items['name_en']= v.name_en;
            items['lastname_en']= v.lastname_en;
            items['phone'] = v.phone;
            items['email'] = v.email;
            items['point'] = v.point;
            items['birthday'] = v.birthday;
            items['customer_info'] = v.customer_info;
            items['address'] = v.address;
            items['id_country'] = v.id_country;
            items['address_outbound'] = v.address_outbound;
            data_search.push(items);

          });
          // you can also use AJAX requests instead of preloaded data
              var suggestions = data_search;//data_search.filter(n => n.label.toLowerCase().startsWith(text))
              update(suggestions);
        }
      });
      },
      onSelect: function(item) {
        input.value = item.label;
        
        $('.autocomplete ').hide();

        $('#customer_title option:selected').removeAttr('selected');
        $('#id_country option:selected').removeAttr('selected');
        //set value 
        $('#id_customer').val(item.id_customer);
        $('#id_card').val(item.id_card);
        $('#driver_license').val(item.driver_license);
        $("#customer_title").val(item.title).trigger('change');
        $('#name').val(item.name).trigger('change');
        $('#lastname').val(item.lastname).trigger('change');
        $('#name_en').val(item.name_en);
        $('#lastname_en').val(item.lastname_en);
        $('#phone').val(item.phone);
        $('#email').val(item.email);
        $('#custom_point').val(item.point);
        $('#id_country').val(item.id_country).trigger('change');
        
        if($('.name_notify_car').length)
          $('.name_notify_car').val(item.title+' '+item.name+' '+item.lastname);

        if(item.birthday)
        {
          if (item.birthday.indexOf("00") !== 0)
          {
            var dx_birthday = item.birthday.split('-');
            dt_birthday = dx_birthday[2]+'/'+dx_birthday[1]+'/'+dx_birthday[0];
            birthday = moment(new Date(dt_birthday)).format("DD/MM/YYYY");

            $('#customer_birthday').val(birthday);
          }
          else
            $('#customer_birthday').val();
        }
        else
        if(item.customer_info)
        { 
          var customer_info = JSON.parse(item.customer_info); 
          $('#customer_birthday').val(customer_info.birthday);

          if (customer_info.birthday.indexOf("00") !== 0)
          {
            var dx_birthday = item.birthday.split('-');
            dt_birthday = dx_birthday[2]+'/'+dx_birthday[1]+'/'+dx_birthday[0];
            birthday = moment(new Date(birthday)).format("DD/MM/YYYY");

            $('#customer_birthday').val(birthday);
          }
          else
            $('#customer_birthday').val();
        }

        if(item.address_outbound==1)
        {
          $('.show-inbound').hide();
          $('.address_outbound').prop("checked", true);
          $("#address_no").prop('required',false);
          $("#province").prop('required',false);
          $("#amphur").prop('required',false);
          $("#district").prop('required',false);
          $("#postcode").prop('required',false);
        }
        else
        {
          $('.address_outbound').prop("checked", false);
          $('.show-inbound').show();
          if(item.address)
          {
            var isValidJSON = true;
            try { JSON.parse(item.address) } catch { isValidJSON = false }
            var json_address = (isValidJSON)?JSON.parse(item.address):'';     
            
            $("#address_no").prop('required',true);
            $("#province").prop('required',true);
            $("#amphur").prop('required',true);
            $("#district").prop('required',true);
            $("#postcode").prop('required',true);

            $('#address_no').val(json_address.address_no);
            $('#address_moo').val(json_address.address_moo);
            $('#address_place').val(json_address.address_place);
            $('#address_soi').val(json_address.address_soi);
            $('#address_road').val(json_address.address_road);
            $('#province').val(json_address.province).change();
            $("#amphur").val(json_address.amphur).change();
            $("#district").val(json_address.district).change();
            $("#postcode").val(json_address.postcode);
            //$("#geo").val(0);
          }
          else
            $("#postcode").val();
        }
    }
  });
}


function ReplaceNumberWithCommas(number) {
    //Seperates the components of the number
    var n= number.toString().split(".");
    //Comma-fies the first part
    n[0] = n[0].replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    //Combines the two sections
    return n.join(".");
}

function moveBookingOtherBranch(old_car, id_branch, id_car_model, id_booking)
{
  $.ajax({
    type:'post',
    dataType:'json',
    url: baseUrl+'/move-booking/'+lang+'/'+id_branch,
    data: {'_token': csrf, id_branch:id_branch, id_car_model:id_car_model, id_booking:id_booking},
    success: function( res ) {
      $('#car_license').empty();
      let arr_not_available_car = [];
      $.each(res.not_available_car, function(i, v_car_model){
        $.each(v_car_model, function(k, v){
          arr_not_available_car.push(v.id_car);
        });
      });

      $.each(res.all_car, function(i, v_car_model){
        $.each(v_car_model, function(k, v){
          let car_license = JSON.parse(v.car_license);
          let text_not_available_car = '';

          if($.inArray(v.id_car, arr_not_available_car) !== -1)
          {
            if(v.id_car==old_car)
              text_not_available_car = '';
            else
              text_not_available_car = ' (ไม่ว่าง)';
          }

          $('#car_license').append('<option value="'+v.id_car+'" data-id_car_model="'+id_car_model+'" data-id_booking="'+id_booking+'"  data-chained="'+id_car_model+'">'+car_license.car_license+text_not_available_car+'</option>');
        });
      });
    }
  });
}


function Carinfo(id_car, id_branch='')
{
  $.ajax({
    type:'post',
    dataType:'json',
    url: baseUrl+'/car-info/'+lang+'/'+id_branch,
    data: {'_token': csrf, id_car:id_car, data_type:'json', id_branch:id_branch},
    success: function( res ) {
      if(res.car_insurance)
      {
        var car_info = JSON.parse(res.car_insurance); 

        $('#id_model_type').val(res.id_model_type);
        $('#car_generation').val(res.car_generation);
        $('#car_color').val(res.car_color);
        $('#car_body_number').val(car_info.car_body_number);
        $('#car_machine_number').val(car_info.car_machine_number);
        $('.text-car-color').html(res.car_color);
        $('.text-car-body-number').html(car_info.car_body_number);
        $('.text-car-machine-number').html(car_info.car_machine_number);
      }
      else
      {
        $('#id_model_type').val('');
        $('#car_generation').val('');
        $('#car_color').val('');
        $('#car_body_number').val('');
        $('#car_machine_number').val('');
        $('.text-car-color').html('');
        $('.text-car-body-number').html('');
        $('.text-car-machine-number').html('');
      }
    }
  });
}

function calPrice(pickup_date, return_date, company=1)
{
  var m = ["","ม.ค.","ก.พ.","มี.ค.","เม.ย.","พ.ค.","มิ.ย","ก.ค.","ส.ค.","ก.ย.","ต.ค.","พ.ย.","ธ.ค."];
  var m_en = ["","Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"];

  var id_brand = $('#id_brand').val();
  var id_car_model = $('#id_car_model').val();
  var id_model_type = $('#id_model_type').val();
  var id_car = $('#car_license').val();
  var pickup_location = $('#pickup_location').val();
  var return_location = $('#return_location').val();
  var pickup_time = $('#pickup_time').val();
  var return_time = $('#return_time').val();
  var car_generation = '';//$('#car_generation').val();
  var is_price_member = $('#is_price_member').val();
  var baby_seat_price = parseInt($('.baby_seat_price').val());
  var car_insurance_price = parseInt($('.insurance_price').val());
  var discount_price = $('.discount_price').val()?parseInt($('.discount_price').val()):0;
  var pickup_carfee = parseInt($('.pickup_carfee').val());
  var return_carfee = parseInt($('.return_carfee').val());
  var pickup_ot = parseInt($('.pickup_ot').val());  
  var return_ot = parseInt($('.return_ot').val());
  var damage_insurance_price = $('.damage_insurance_price').val()?parseInt($('.damage_insurance_price').val()):0;
  var rent_car_type = $('#rent_car_type').val();
  var is_month = $('#is_month').val();
  var is_week = $('#is_week').val();
  var is_daily = $('#is_daily').val();
  var return_other_branch_price = parseInt($('.return_other_branch_price').val());
  console.log($('#car_generation').val());
  $.ajax({
    type:'post',
    dataType:'json',
    url: baseUrl+'/calculate-booking/'+lang+'/'+id_branch,
    data: {'_token': csrf, id_brand:id_brand, id_car_model:id_car_model, id_model_type:id_model_type, id_car:id_car, pickup_location:pickup_location, return_location:return_location, pickup_date:pickup_date, return_date:return_date, pickup_time:pickup_time, return_time:return_time, car_generation:car_generation, company:company},
    success: function( res ) {
      var daily_all_price = 0;
      var weekly_all_price = 0;
      var monthly_all_price = 0;
      var overtime_price = 0;
      var vat = 0;
      var total_price = 0;
      var text_daily_rental = '';
      var text_weekly_rental = '';
      var text_month_rental = '';
      var text_daily_rental_en = '';
      var text_weekly_rental_en = '';
      var text_month_rental_en = '';
      var return_other_branch_price = 0;

      $('#app_id_car').val(res.car_price.id_car);
      if((res.car_price.total_all_day==1)&&(res.car_price.grace_period_hours<4))
        overtime_price = parseInt(res.car_price.grace_period_price);
      else
        overtime_price = parseInt(res.car_price.grace_period_price_member);

      if(res.car_price.is_booking==0)
        $('#message-alert-booking').val(res.car_price.message_th);
      else
        $('#message-alert-booking').val('');

      $('#total_all_day').val(res.car_price.total_all_day);
      
      if(res.car_price.daily_all_price)
      {
        $('.show-daily').show();
        $('#is_daily').val(1);
        $('#rent_car_type').val('1').trigger('change');

        $('.tr-daily-price').remove();
        var daily_price_date = JSON.parse(res.car_price.daily_price_date);
        var arr_date = [];
        var price_array = [];

        $.each(daily_price_date,function(data_date,val){         
          var dx = data_date.split('-');
          var dt = new Date(parseInt(dx[0]), parseInt(dx[1])-1, parseInt(dx[2]), 0, 0, 0, 0);
          var date_price = dx[2]+' '+m[parseInt(dx[1])]+' '+dx[0];
          var price = (res.car_price.total_all_day>1)?val.member_price:val.price;

          if((res.car_price.total_all_day==1)&&(res.car_price.grace_period_hours>4))
            price = val.member_price;

          $('.tb-daily-price').append('<tr class="tr-daily-price"><td><div class="checkbox" style="padding-top:0px;"><label><input type="checkbox" name="is_holiday['+data_date+']" '+(val.title?'checked':'')+' value="1"></label></div></td><td>'+date_price+' '+'<span class="font14">'+val.title+'</span></td><td><input type="text" name="daily_price['+data_date+']" class="form-control text-right daily-price" value="'+price+'"></td></tr>');

          daily_all_price = daily_all_price + parseInt(price);
          arr_date.push(data_date);

          price_array.push(parseInt(price));
        });

        $('.daily-price').change(function(){
          if($(this).val())
          {
            calDailyPrice();
            shortCalPrice();
          }
        });

        $('#data-date').val(arr_date.join(', '));
        $('#day-no').val(res.car_price.total_day);
        $('#car-price-daily').val(daily_all_price);
        $('.text-day-no').html(res.car_price.total_day);
        $('.text-all-daily-price').html(ReplaceNumberWithCommas(daily_all_price.toFixed(2)));   

        count_price_array = price_array.reduce(function (r, a) {
          r[a] = (r[a] || 0) + 1;
          return r;
        }, {});

        const keys = Object.keys(count_price_array);
        keys.sort((a, b) => b - a);
        const count_price_keys = keys.reduce((obj, key) => {
          obj[key] = count_price_array[key];
          return obj;
        }, {});
        
        var price_html = '';
        var price_html_en = '';
        $.each(count_price_keys,function(i_price,v_day){
          var total_price_day = i_price*v_day;
          price_html += 'ค่าเช่าวันละ '+ReplaceNumberWithCommas(i_price)+' x '+v_day+' วัน = '+ReplaceNumberWithCommas(total_price_day)+' บาท<br>';
          price_html_en += 'Rent per day '+ReplaceNumberWithCommas(i_price)+' x '+v_day+' Day(s) = '+ReplaceNumberWithCommas(total_price_day)+' Bath<br>';
        });     

        if(res.car_price.total_day>0)
        {
          text_daily_rental = res.car_price.total_day+' วัน';
          text_daily_rental_en = res.car_price.total_day+' days';
          $('.text-daily-price').html(price_html+'<br>');
          $('.text-daily-price-en').html(price_html_en+'<br>');
        }
        else
        {
          $('.text-daily-price').html('');
          $('.text-daily-price-en').html('');
        }
      }
      else
      {
        $('.show-daily').hide();
        $('#is_daily').val(0);
        $('#day-no').val(0);
        $("#data-date").val('');
        $('.text-daily-price').html('');
        $('.text-daily-price-en').html('');
      }

      if(res.car_price.weekly_all_price)
      {
        $('.show-week').show();
        $('#is_week').val(1);
        $('#rent_car_type').val('2').trigger('change');
        $('.tr-week-price').remove();
        var weekly_price_date = JSON.parse(res.car_price.weekly_price_date);
        var price_week_array = [];
        is_week = 1;

        $.each(weekly_price_date,function(data_week,val){         
          var price = val.price;

          $('.tb-week-price').append('<tr class="tr-week-price"><td>'+data_week+'</td><td><input type="text" name="week_price['+data_week+']" class="form-control text-right week-price" value="'+price+'"></td></tr>');

          weekly_all_price = weekly_all_price + parseInt(price);

          price_week_array.push(parseInt(price));
        });

        $('.week-price').change(function(){
          if($(this).val())
          {
            calWeeklyPrice();
            shortCalPrice();
          }
        });
    
        $('.text-week-no').html(res.car_price.total_week);
        $('.week-rent').val(res.car_price.total_week);
        $('.text-all-week-price').html(ReplaceNumberWithCommas(weekly_all_price.toFixed(2)));

        count_price_week_array = price_week_array.reduce(function (r, a) {
          r[a] = (r[a] || 0) + 1;
          return r;
        }, {});

        var price_week_html = '';
        var price_week_html_en = '';
        $.each(count_price_week_array,function(i_price,v_week){
          var total_price_week = i_price*v_week;
          price_week_html += 'ค่าเช่าสัปดาห์ละ '+ReplaceNumberWithCommas(i_price)+' x '+v_week+' สัปดาห์ = '+ReplaceNumberWithCommas(total_price_week)+' บาท<br>';
          price_week_html_en += 'Rent per week '+ReplaceNumberWithCommas(i_price)+' x '+v_week+' Week(s) = '+ReplaceNumberWithCommas(total_price_week)+' Bath<br>';
        });

        if(res.car_price.total_week>0)
        {
          text_weekly_rental = res.car_price.total_week+' สัปดาห์';
          text_weekly_rental_en = res.car_price.total_week+' weeks';
          $('.text-weekly-price').html(price_week_html+'<br>');
          $('.text-weekly-price-en').html(price_week_html_en+'<br>');
        }
        else
        {
          $('.text-weekly-price').html('');
          $('.text-weekly-price-en').html('');
        }
      }
      else
      {
        is_week = 0;
        $('.show-week').hide();
        $('#is_week').val(0);
        $('.text-weekly-price').html('');
        $('.text-weekly-price-en').html('');
      }

      if(res.car_price.monthly_all_price)
      { 
        $('.show-month').show();
        $('#is_month').val(1);
        $('#rent_car_type').val('3').trigger('change');
        $('.tr-month-price').remove();
        var monthly_price_date = JSON.parse(res.car_price.monthly_price_date);
        var price_monthly_array = [];
        is_month = 1;

        $.each(monthly_price_date,function(data_month,val){         
          var price = val.price;

          $('.tb-month-price').append('<tr class="tr-month-price"><td>'+data_month+'</td><td><input type="text" name="month_price['+data_month+']" class="form-control text-right month-price" value="'+price+'"></td></tr>');

          monthly_all_price = monthly_all_price + parseInt(price);

          price_monthly_array.push(parseInt(price));
        });

        $('.month-price').change(function(){
          if($(this).val())
          {
            calMonthlyPrice();
            shortCalPrice();
          }
        });

        $('.text-month-no').html(res.car_price.total_month);
        $('.month-rent').val(res.car_price.total_month);
        $('.text-all-month-price').html(ReplaceNumberWithCommas(monthly_all_price.toFixed(2)));

        count_price_month_array = price_monthly_array.reduce(function (r, a) {
          r[a] = (r[a] || 0) + 1;
          return r;
        }, {});

        var price_month_html = '';
        var price_month_html_en = '';
        $.each(count_price_month_array,function(i_price,v_month){
          var total_price_month = i_price*v_month;
          price_month_html += 'ค่าเช่าเดือนละ '+ReplaceNumberWithCommas(i_price)+' x '+v_month+' เดือน = '+ReplaceNumberWithCommas(total_price_month)+' บาท<br>';
          price_month_html_en += 'Rent per month '+ReplaceNumberWithCommas(i_price)+' x '+v_month+' Month(s) = '+ReplaceNumberWithCommas(total_price_month)+' Bath<br>';
        });

        if(res.car_price.total_month>0)
        {
          text_month_rental = res.car_price.total_month+' เดือน';
          text_month_rental_en = res.car_price.total_month+' months';
          $('.text-monthly-price').html(price_month_html+'<br>');
          $('.text-monthly-price-en').html(price_month_html_en+'<br>');
        }
        else
        {
          $('.text-monthly-price').html('');
          $('.text-monthly-price-en').html('');
        }
      }
      else
      {
        is_month = 0;
        $('.show-month').hide();
        $('#is_month').val(0);
      }

      pickup_carfee = res.car_price.pickup_location_carfee;
      return_carfee = res.car_price.return_location_carfee;
      pickup_ot = res.car_price.pickup_ot_price;
      return_ot = res.car_price.return_ot_price;
      return_other_branch_price = parseInt(res.car_price.return_other_branch_price);

      if(!is_month)
        monthly_all_price = 0;

      if(!is_week)
        weekly_all_price = 0;

      damage_insurance_price = res.car_price.damage_insurance_price;
      total_price = (daily_all_price+weekly_all_price+monthly_all_price+overtime_price+pickup_carfee+return_carfee+pickup_ot+return_ot+baby_seat_price+return_other_branch_price+car_insurance_price)-discount_price;
      
      if($('#company').length)
      {
        if($('#company').val()==1)
          vat = (total_price>0)?parseFloat((total_price*7)/100):0;
        else
          vat = 0;
      }
      else
        vat = (total_price>0)?parseFloat((total_price*7)/100):0;
      
      total_price = (total_price>0)?total_price+vat+damage_insurance_price:0;

      $('#total_all_day').val(res.car_price.total_all_day);
      if((res.car_price.total_all_day==1)&&(res.car_price.grace_period_hours<4))
        $('#overtime').val(res.car_price.grace_period_hours);
      else
        $('#overtime').val(res.car_price.grace_period_hours);

      $('.text_grace_period_hours').text(res.car_price.grace_period_hours);
      $('.text_grace_period_minutes').text(res.car_price.grace_period_minutes);
      $('.overtime_price').val(overtime_price.toFixed(2));
      $('.pickup_carfee').val(pickup_carfee.toFixed(2));
      $('.return_carfee').val(return_carfee.toFixed(2));
      $('.pickup_ot').val(pickup_ot.toFixed(2));
      $('.return_ot').val(return_ot.toFixed(2));
      $('.text-car-insurance-price').html(ReplaceNumberWithCommas(res.car_price.car_insurance_price.toFixed(2)));
      $('.return_other_branch_price').val(return_other_branch_price.toFixed(2));
      $('.text-return-other-branch-price').html(ReplaceNumberWithCommas(return_other_branch_price.toFixed(2)));
      //$('.insurance_price').val(car_insurance_price.toFixed(2));
      //console.log(res.car_price.vat_all_price);
      //console.log(vat);
      $('.vat').val(vat.toFixed(2));
      $('.damage_insurance_price').val(res.car_price.damage_insurance_price.toFixed(2));
      $('.total_price').val(total_price.toFixed(2));
      //console.log(vat.toFixed(2));
      //copy text
      $('.text-car-title').html(res.car_price.car_title+' '+res.car_price.car_model_title);

      var dx_pickup_date = res.car_price.pickup_date.split('-');
      var pickup_date = dx_pickup_date[2]+' '+m[parseInt(dx_pickup_date[1])]+' '+(parseInt(dx_pickup_date[0]));
      $('.text-pickup-car').html(pickup_date+' '+res.car_price.pickup_time+' น.');
      
      var pickup_date_en = dx_pickup_date[2]+' '+m_en[parseInt(dx_pickup_date[1])]+' '+(parseInt(dx_pickup_date[0]));
      var pickup_datetime = res.car_price.pickup_date+' '+res.car_price.pickup_time;
      var pickup_time = new Date(pickup_datetime).toLocaleTimeString().replace(/([\d]+:[\d]{2})(:[\d]{2})(.*)/, "$1$3");
      $('.text-pickup-car-en').html(pickup_date_en+' '+pickup_time);

      var dx_return_date = res.car_price.return_date.split('-');
      var return_date = dx_return_date[2]+' '+m[parseInt(dx_return_date[1])]+' '+(parseInt(dx_return_date[0]));
      $('.text-return-car').html(return_date+' '+res.car_price.return_time+' น.');

      var return_date_en = dx_return_date[2]+' '+m_en[parseInt(dx_return_date[1])]+' '+(parseInt(dx_return_date[0]));
      var return_datetime = res.car_price.pickup_date+' '+res.car_price.return_time;
      var return_time = new Date(return_datetime).toLocaleTimeString().replace(/([\d]+:[\d]{2})(:[\d]{2})(.*)/, "$1$3");
      $('.text-return-car-en').html(return_date_en+' '+return_time);

      //console.log($('#text_custom_pickup_location').val());
      if($('#text_custom_pickup_location').val())
      {
        $('.text-pickup-location').html($('#text_custom_pickup_location').val());
        $('.text-pickup-location-en').html($('#text_custom_pickup_location').val());
      }
      else
      {
        $('.text-pickup-location').html(res.car_price.pickup_location_title);
        $('.text-pickup-location-en').html(res.car_price.pickup_location_title_en);
      }

      if($('#text_custom_return_location').val())
      {
        $('.text-return-location').html($('#text_custom_return_location').val());
        $('.text-return-location-en').html($('#text_custom_return_location').val());
      }
      else
      {
        $('.text-return-location').html(res.car_price.return_location_title);
        $('.text-return-location-en').html(res.car_price.return_location_title_en);
      }

      $('.text-insurance').html('รวมวันเช่า '+text_month_rental+' '+text_weekly_rental+' '+text_daily_rental+' คุ้มครองแบบประกันภัยชั้น 3 ไม่รวมประกันอุบัติเหตุ');
      $('.text-insurance-en').html('Total Rent '+text_month_rental_en+' '+text_weekly_rental_en+' '+text_daily_rental_en+'. Third-class insurance coverage, Rental fee not includes accident insurance.');

      if(res.car_price.grace_period_price>0)
      {
        if((res.car_price.total_all_day==1)&&(res.car_price.grace_period_hours<4))
        {
          $('.text-grace-period-hours').html('<br>ค่าเกินเวลารับรถ '+res.car_price.grace_period_hours+' ชั่วโมง(เกิน 4 ชั่วโมงคิดเป็น 1 วัน) = '+ReplaceNumberWithCommas(res.car_price.grace_period_price.toFixed(2))+' บาท<br><br>');
          $('.text-grace-period-hours-en').html('<br>Drop-off Time Overdue Rate '+res.car_price.grace_period_hours+' Hours(More than 4 hours, count as 1 day fine) = '+ReplaceNumberWithCommas(res.car_price.grace_period_price.toFixed(2))+' Bath<br><br>');
        }
        else
        {
          $('.text-grace-period-hours').html('<br>ค่าเกินเวลารับรถ '+res.car_price.grace_period_hours+' ชั่วโมง(เกิน 4 ชั่วโมงคิดเป็น 1 วัน) = '+ReplaceNumberWithCommas(res.car_price.grace_period_price_member.toFixed(2))+' บาท<br><br>');
          $('.text-grace-period-hours-en').html('<br>Drop-off Time Overdue Rate '+res.car_price.grace_period_hours+' Hours(More than 4 hours, count as 1 day fine) = '+ReplaceNumberWithCommas(res.car_price.grace_period_price_member.toFixed(2))+' Bath<br><br>');
        }
      }
      else
      {
        $('.text-grace-period-hours').html('');
        $('.text-grace-period-hours-en').html('');
      }
      

      $('.text-return-other-branch-price').html(return_other_branch_price.toFixed(2));
      $('.text-return-other-branch-price-en').html(return_other_branch_price.toFixed(2));
      $('.return_other_branch_price').val(return_other_branch_price.toFixed(2));

      $('.text-pickup-carfee').html(pickup_carfee.toFixed(2));
      $('.text-return-carfee').html(return_carfee.toFixed(2));

      if((pickup_ot>0)||(return_ot>0))
      {
        var text_car_ot = 'ค่านอกเวลาทำการ (เวลาทำการ 8.00-20.00 น.)<br>';
        var text_car_ot_en ='Out of business hours Rate (08.00 AM -08.00 PM)<br>';

        if(pickup_ot>0)
        {
          text_car_ot += res.car_price.pickup_ot_text+' = '+ReplaceNumberWithCommas(pickup_ot.toFixed(2))+' บาท<br>';
          text_car_ot_en += res.car_price.pickup_ot_text_en+' = '+ReplaceNumberWithCommas(pickup_ot.toFixed(2))+' Bath<br>';
          //text_car_ot += carPickupOtTime(res.car_price.pickup_time)+' = '+ReplaceNumberWithCommas(pickup_ot.toFixed(2))+' บาท<br>';
          //text_car_ot_en += carPickupOtTimeEN(res.car_price.pickup_time)+' = '+ReplaceNumberWithCommas(pickup_ot.toFixed(2))+' Bath<br>';
        }        

        if(return_ot>0)
        {
          text_car_ot += res.car_price.return_ot_text+' = '+ReplaceNumberWithCommas(return_ot.toFixed(2))+' บาท<br>';
          text_car_ot_en += res.car_price.return_ot_text_en+' = '+ReplaceNumberWithCommas(return_ot.toFixed(2))+' Bath<br>';
          //text_car_ot += carReturnOtTime(res.car_price.return_time)+' = '+ReplaceNumberWithCommas(return_ot.toFixed(2))+' บาท<br>';
          //text_car_ot_en += carReturnOtTimeEN(res.car_price.return_time)+' = '+ReplaceNumberWithCommas(return_ot.toFixed(2))+' Bath<br>';
        }

        $('.text-car-ot').html(text_car_ot+'<br>');
        $('.text-car-ot-en').html(text_car_ot_en+'<br>');
      }
      else
      {
        $('.text-car-ot').html('');
        $('.text-car-ot-en').html('');
      }

      $('.text-vat').html(ReplaceNumberWithCommas(vat.toFixed(2)));
      $('.text-damage-insurance-price').html(ReplaceNumberWithCommas(res.car_price.damage_insurance_price.toFixed(2)));
      $('.text-total-price').html(ReplaceNumberWithCommas(total_price.toFixed(2)));
      $('.text-all-total-price').html(ReplaceNumberWithCommas((total_price-1000).toFixed(2)));
    }
  });
}

function shortCalPrice()
{
  var overtime_price = $('.overtime_price').val()?parseInt($('.overtime_price').val()):0;
  var baby_seat_price = $('.baby_seat_price').val()?parseInt($('.baby_seat_price').val()):0;
  var insurance_price = $('.insurance_price').val()?parseInt($('.insurance_price').val()):0;
  var discount_price = $('.discount_price').val()?parseInt($('.discount_price').val()):0;
  var pickup_carfee = $('.pickup_carfee').val()?parseInt($('.pickup_carfee').val()):0;
  var return_carfee = $('.return_carfee').val()?parseInt($('.return_carfee').val()):0;
  var pickup_ot = $('.pickup_ot').val()?parseInt($('.pickup_ot').val()):0;  
  var return_ot = $('.return_ot').val()?parseInt($('.return_ot').val()):0;
  var damage_insurance_price = $('.damage_insurance_price').val()?parseInt($('.damage_insurance_price').val()):0;
  var daily_all_price = 0;
  var weekly_all_price = 0;
  var monthly_all_price = 0;
  var total_price = 0;
  var vat = 0;
  var is_month = $('#is_month').val();
  var is_week = $('#is_week').val();
  var is_daily = $('#is_daily').val();
  var return_other_branch_price = $('.return_other_branch_price').val()?parseInt($('.return_other_branch_price').val()):0;
  console.log(damage_insurance_price);
  if(is_month==0)
    monthly_all_price = 0;
  else
  {
    if($('.tb-month-price').length)
      monthly_all_price = calMonthlyPrice();
  }

  if(is_week==0)
    weekly_all_price = 0;
  else
  {
    if($('.tb-week-price').length)
      weekly_all_price = calWeeklyPrice();
  }

  if(is_daily==0)
    daily_all_price = 0;
  else
  {
    if($('.tb-daily-price').length)
      daily_all_price = calDailyPrice();
  }

  total_price = (daily_all_price+monthly_all_price+weekly_all_price+overtime_price+pickup_carfee+return_carfee+pickup_ot+return_ot+baby_seat_price+return_other_branch_price+insurance_price)-discount_price;
  
  if($('#company').length)
    vat = ($('#company').val()==1)?parseFloat((total_price*7)/100):0;
  else
    vat = parseFloat((total_price*7)/100);

  total_price = total_price+vat+damage_insurance_price;
  //console.log(vat);
  $('.vat').val(vat.toFixed(2));
  $('.total_price').val(total_price.toFixed(2));

  $('.text-vat').html(ReplaceNumberWithCommas(vat.toFixed(2)));
  $('.text-total-price').html(ReplaceNumberWithCommas(total_price.toFixed(2)));
  $('.text-all-total-price').html(ReplaceNumberWithCommas((total_price-1000).toFixed(2)));
}

function calMonthlyPrice()
{
  var monthly_price = 0;
  var price_array = [];

  $('.month-price').each(function() {
      monthly_price = monthly_price+parseInt($(this).val());
      price_array.push(parseInt($(this).val()));
  });

  count_price_array = price_array.reduce(function (r, a) {
    r[a] = (r[a] || 0) + 1;
    return r;
  }, {});

  var price_month_html = '';
  var price_month_html_en = '';
  $.each(count_price_array,function(i_price,v_month){
    var total_price_month = i_price*v_month;
    price_month_html += 'ค่าเช่าเดือนละ '+ReplaceNumberWithCommas(i_price)+' x '+v_month+' เดือน = '+ReplaceNumberWithCommas(total_price_month)+' บาท<br>';
    price_month_html_en += 'Rent per month '+ReplaceNumberWithCommas(i_price)+' x '+v_month+' Month(s) = '+ReplaceNumberWithCommas(total_price_month)+' Bath<br>';
  }); 

  $('.text-all-month-price').html(ReplaceNumberWithCommas(monthly_price.toFixed(2)));
  $('.text-monthly-price').html(price_month_html+'<br>');
  $('.text-monthly-price-en').html(price_month_html_en+'<br>');

  return monthly_price;
}

function calWeeklyPrice()
{
  var weekly_price = 0;
  var price_array = [];

  $('.week-price').each(function() {
      weekly_price = weekly_price+parseInt($(this).val());

      price_array.push(parseInt($(this).val()));
  });

  count_price_array = price_array.reduce(function (r, a) {
    r[a] = (r[a] || 0) + 1;
    return r;
  }, {});

  var price_week_html = '';
  var price_week_html_en = '';
  $.each(count_price_array,function(i_price,v_week){
    var total_price_week = i_price*v_week;
    price_week_html += 'ค่าเช่าสัปดาห์ละ '+ReplaceNumberWithCommas(i_price)+' x '+v_week+' สัปดาห์ = '+ReplaceNumberWithCommas(total_price_week)+' บาท<br>';
    price_week_html_en += 'Rent per week '+ReplaceNumberWithCommas(i_price)+' x '+v_week+' Week(s) = '+ReplaceNumberWithCommas(total_price_week)+' บาท<br>';
  }); 

  $('.text-all-week-price').html(ReplaceNumberWithCommas(weekly_price.toFixed(2)));
  $('.text-weekly-price').html(price_week_html+'<br>');
  $('.text-weekly-price-en').html(price_week_html_en+'<br>');

  return weekly_price;
}

function calDailyPrice()
{
  var daily_price = 0;
  let price_array = [];

  $('.daily-price').each(function() {
      daily_price = daily_price+parseInt($(this).val());

      price_array.push(parseInt($(this).val()));
  });
  
  count_price_array = price_array.reduce(function (r, a) {
    r[a] = (r[a] || 0) + 1;
    return r;
  }, {});

  // 1. เรียง key จากมากไปน้อย
  const keys = Object.keys(count_price_array).sort((a, b) => b - a);

  let price_html = '';
  let price_html_en = '';

  // 2. วนลูปด้วย array ของ keys ที่เรียงแล้วแทน
  $.each(keys, function(index, i_price) {
    // ดึงค่า v_day จาก object เดิม
    const v_day = count_price_array[i_price];
    const total_price_day = i_price * v_day;
    
    price_html += 'ค่าเช่าวันละ ' + ReplaceNumberWithCommas(i_price) + ' x ' + v_day + ' วัน = ' + ReplaceNumberWithCommas(total_price_day) + ' บาท<br>';
    price_html_en += 'Rent per day ' + ReplaceNumberWithCommas(i_price) + ' x ' + v_day + ' Day(s) = ' + ReplaceNumberWithCommas(total_price_day) + ' Bath<br>';
  });

  /*
  const keys = Object.keys(count_price_array);
  keys.sort((a, b) => b - a);
  const count_price_keys = keys.reduce((obj, key) => {
    obj[key] = count_price_array[key];
    return obj;
  }, {});

  var price_html = '';
  var price_html_en = '';
  $.each(count_price_keys,function(i_price,v_day){
    var total_price_day = i_price*v_day;
    price_html += 'ค่าเช่าวันละ '+ReplaceNumberWithCommas(i_price)+' x '+v_day+' วัน = '+ReplaceNumberWithCommas(total_price_day)+' บาท<br>';
    price_html_en += 'Rent per day '+ReplaceNumberWithCommas(i_price)+' x '+v_day+' Day(s) = '+ReplaceNumberWithCommas(total_price_day)+' Bath<br>';
  });  
  */

  $('.text-all-daily-price').html(ReplaceNumberWithCommas(daily_price.toFixed(2)));
  $('.text-daily-price').html(price_html+'<br>');
  $('.text-daily-price-en').html(price_html_en+'<br>');

  return daily_price;
}

function getDates(pickup_date, return_date) {
  var dateArray = [];
  var currentDate = moment(pickup_date);
  var stopDate = moment(return_date);
  while (currentDate <= stopDate) {
      dateArray.push( moment(currentDate).format('YYYY-MM-DD') )
      currentDate = moment(currentDate).add(1, 'days');
  }
  return dateArray;
}

function nWeeks(pickup_date, return_date) {
  var WEEK = 1000 * 60 * 60 * 24 * 7;

  var date1ms = pickup_date.getTime();
  var date2ms = return_date.getTime();

  var diff = Math.abs(date2ms - date1ms);

  return Math.floor(diff / WEEK);
}

function pad(pad, str, padLeft) {
  if (typeof str === 'undefined') 
    return pad;
  if (padLeft) {
    return (pad + str).slice(-pad.length);
  } else {
    return (str + pad).substring(0, pad.length);
  }
}

function showDate(pickup_date, return_date, is_change)
{
  m = ["","ม.ค.","ก.พ.","มี.ค.","เม.ย.","พ.ค.","มิ.ย","ก.ค.","ส.ค.","ก.ย.","ต.ค.","พ.ย.","ธ.ค."];
  
  //pickup date
  dx_pickup_date = new Date(pickup_date);
  dt_pickup_date = dx_pickup_date.getFullYear()+"-"+pad("00",(dx_pickup_date.getMonth()+1),true)+"-"+pad("00",dx_pickup_date.getDate(),true)
  new_pickup_date = dt_pickup_date.split('-');
  //console.log(dt_pickup_date);
  $('.pickup-date').val(dt_pickup_date);
  $('#pickup_date').val(new_pickup_date[2]+'/'+new_pickup_date[1]+'/'+new_pickup_date[0]);

  //return date
  dx_return_date = new Date(return_date);
  dt_return_date = dx_return_date.getFullYear()+"-"+pad("00",(dx_return_date.getMonth()+1),true)+"-"+pad("00",dx_return_date.getDate(),true)
  new_return_date = dt_return_date.split('-');

  $('.return-date').val(dt_return_date);
  $('#return_date').val(new_return_date[2]+'/'+new_return_date[1]+'/'+new_return_date[0]);

  select_pickup_date = new_pickup_date[0]+'-'+new_pickup_date[1]+'-'+new_pickup_date[2];
  select_return_date = new_return_date[0]+'-'+new_return_date[1]+'-'+new_return_date[2];

  if(is_change)
    calPrice(select_pickup_date, select_return_date)
}

function carPickupOtTime(pickup_time)
{
  //compare time
  var pickupDate = new Date();
  pickupDate.setHours(parseInt(pickup_time.substr(0, 2), 10), parseInt(pickup_time.substr(3, 2), 10), 0, 0);
  var pickup_timestamp = pickupDate.getTime();

  var pickup_ot_time_8 = '08:00';
  pickupDate.setHours(parseInt(pickup_ot_time_8.substr(0, 2), 10), parseInt(pickup_ot_time_8.substr(3, 2), 10), 0, 0);
  var pickup_ot_time_8_pickup_timestamp = pickupDate.getTime();

  var pickup_ot_time_20 = '20:00';
  pickupDate.setHours(parseInt(pickup_ot_time_20.substr(0, 2), 10), parseInt(pickup_ot_time_20.substr(3, 2), 10), 0, 0);
  var pickup_ot_time_20_timestamp = pickupDate.getTime();

  if(pickup_timestamp<pickup_ot_time_8_pickup_timestamp)
     return 'รับรถ : ค่าล่วงเวลาก่อน 8:00 น.';
  else
  if(pickup_timestamp>pickup_ot_time_20_timestamp)
    return 'รับรถ : ค่าล่วงเวลาหลัง 20:00 น.';
}

function carPickupOtTimeEN(pickup_time)
{
  //compare time
  var pickupDate = new Date();
  pickupDate.setHours(parseInt(pickup_time.substr(0, 2), 10), parseInt(pickup_time.substr(3, 2), 10), 0, 0);
  var pickup_timestamp = pickupDate.getTime();

  var pickup_ot_time_8 = '08:00';
  pickupDate.setHours(parseInt(pickup_ot_time_8.substr(0, 2), 10), parseInt(pickup_ot_time_8.substr(3, 2), 10), 0, 0);
  var pickup_ot_time_8_pickup_timestamp = pickupDate.getTime();

  var pickup_ot_time_20 = '20:00';
  pickupDate.setHours(parseInt(pickup_ot_time_20.substr(0, 2), 10), parseInt(pickup_ot_time_20.substr(3, 2), 10), 0, 0);
  var pickup_ot_time_20_timestamp = pickupDate.getTime();

  if(pickup_timestamp<pickup_ot_time_8_pickup_timestamp)
    return 'Pick-up car : Overtime before 08:00 AM.';
  else
  if(pickup_timestamp>pickup_ot_time_20_timestamp)
    return 'Pick-up car : Overtime after 08:00 PM.';
}

function carReturnOtTime(return_time)
{  
  //compare time
  var returnDate = new Date();
  returnDate.setHours(parseInt(return_time.substr(0, 2), 10), parseInt(return_time.substr(3, 2), 10), 0, 0);
  return_timestamp = returnDate.getTime();

  var return_ot_time_8 = '08:00';
  returnDate.setHours(parseInt(return_ot_time_8.substr(0, 2), 10), parseInt(return_ot_time_8.substr(3, 2), 10), 0, 0);
  var return_ot_time_8_timestamp = returnDate.getTime();

  var return_ot_time_20 = '20:00';
  returnDate.setHours(parseInt(return_ot_time_20.substr(0, 2), 10), parseInt(return_ot_time_20.substr(3, 2), 10), 0, 0);
  var return_ot_time_20_timestamp = returnDate.getTime();

  if(return_timestamp<return_ot_time_8_timestamp)
     return 'คืนรถ : ค่าล่วงเวลาก่อน 8:00 น.';
  else
  if(return_timestamp>return_ot_time_20_timestamp)
    return 'คืนรถ : ค่าล่วงเวลาหลัง 20:00 น.';
}

function carReturnOtTimeEN(return_time)
{  
  //compare time
  var returnDate = new Date();
  returnDate.setHours(parseInt(return_time.substr(0, 2), 10), parseInt(return_time.substr(3, 2), 10), 0, 0);
  return_timestamp = returnDate.getTime();

  var return_ot_time_8 = '08:00';
  returnDate.setHours(parseInt(return_ot_time_8.substr(0, 2), 10), parseInt(return_ot_time_8.substr(3, 2), 10), 0, 0);
  var return_ot_time_8_timestamp = returnDate.getTime();

  var return_ot_time_20 = '20:00';
  returnDate.setHours(parseInt(return_ot_time_20.substr(0, 2), 10), parseInt(return_ot_time_20.substr(3, 2), 10), 0, 0);
  var return_ot_time_20_timestamp = returnDate.getTime();

  if(return_timestamp<return_ot_time_8_timestamp)
     return 'Drop-off car: Overtime before 08:00 AM.';
  else
  if(return_timestamp>return_ot_time_20_timestamp)
    return 'Drop-off car: Overtime after 08:00 PM.';  
}

function modalContinueCar(id_booking, booking_code)
{
  $.ajax({
    type: 'post',
    url: baseUrl+'/modal-continue-car/'+lang+'/'+id_branch,
    data: {'_token': csrf, id_booking:id_booking, booking_code:booking_code},
    beforeSend: function(){
      $('.box-loading').show().html('<div class="text-center"><span  class="spinner-border text-orange" role="status" style="width: 3rem; height: 3rem;"></span><h5 class="mt-2">กรุณารอสักครู่</h5></div>');
    },
    success: function(res){
      $('.box-loading').hide();
      $('#modal-data').html( res );
      $('#modal-data .modal').modal();
      $('.overlay').hide();

      $(".modal").on("shown.bs.modal", function () {
        if ($(".modal-backdrop").length > 1) {
            $(".modal-backdrop").not(':first').remove();
        }
            });
      }
  });
}

function modalViewImage(id_booking, booking_code, id_file, image_type)
{
  $.ajax({
    type: 'post',
    url: baseUrl+'/view-image/'+lang+'/'+id_branch,
    data: {'_token': csrf, id_booking:id_booking, booking_code:booking_code, id_file:id_file, image_type:image_type},
    beforeSend: function(){
        $('.box-loading').show().html('<div class="text-center"><span  class="spinner-border text-orange" role="status" style="width: 3rem; height: 3rem;"></span><h5 class="mt-2">กรุณารอสักครู่</h5></div>');
      },
    success: function(res){
        $('.box-loading').hide();
        $('#modal-data').html( res );
        $('#modal-data .modal').modal();
        $('.overlay').hide();

        $(".modal").on("shown.bs.modal", function () {
            if ($(".modal-backdrop").length > 1) {
                $(".modal-backdrop").not(':first').remove();
            }
        });

        $('.btn-close-image').click(function(){
          $(".modal-backdrop").remove();
        })
    }
  });
}

function chartByPartner(data_count='', partner_booking='', booking_price='', total_booking='', booking_channel='')
{
  const arr_channel_booking = [];
  const arr_channel_booking_color = [];

  $.each(partner_booking, function(i, v) {
    var percen_channel = parseInt(v.sum)?Math.ceil((parseInt(v.sum)*100)/parseInt(total_booking)):0;
    $('.text-channel-percent-'+i).html(percen_channel+'%');
    if(v.sum)
      $('.text-channel-booking-'+i).html(' (<span class="text-orange">'+v.sum+'</span> รายการ)');
    else
      $('.text-channel-booking-'+i).html(' (<span class="text-orange">0</span> รายการ)');

    arr_channel_booking.push(v.sum);
    arr_channel_booking_color.push(v.color);
  });

  let chart_html = '';
  chart_html +=  '<div class="mt-2 chart-legend chart-legend--line-3 chart-legend-sm--line-2 chart-legend--doughnut">';
  $.each(booking_channel, function(i, v) {
    let percen_channel = (partner_booking[i])?(parseInt(partner_booking[i].sum)?Math.ceil((parseInt(partner_booking[i].sum)*100)/parseInt(total_booking)):0):0;
    let channel_name = v;
      channel_name = channel_name.replace(' ', '_');
      channel_name = channel_name.replace('/', '_');
      channel_name = channel_name.replace('.', '_');
      channel_name = channel_name.replace('@', '');

    chart_html += '<div class="chart-legend__item mr-2">';
      chart_html += '<span class="chart-legend__circle '+(channel_name.toLowerCase())+'"></span>';
      chart_html += '<div class="chart-legend__info">';
        chart_html += '<span class="chart-legend__title">'+v+'</span>';
        chart_html += '<span class="chart-legend__subtitle"><span class="text-channel-percent-'+i+' text-orange">'+percen_channel+'%</span></span>';
      chart_html += '</div>';
    chart_html += '</div>';
  });
  chart_html += '</div>';

  $('.chart-booking-channel').html(chart_html);

  $.each(booking_price, function(i, v) {
    $('.text-channel-price-'+i).html('รายรับ <span class="text-orange">'+ReplaceNumberWithCommas(v.sum.toFixed(2))+'</span>฿');
  });

  const data = {
      labels: [],
      datasets: [
      {
          label: 'รายการจอง',
          data: arr_channel_booking,
          backgroundColor: arr_channel_booking_color
      }
    ]
  };

  $(document).ready(function() {  
    var ctx = document.getElementById("chart_sum_booking_by_channel");  
    window.myBar = new Chart(ctx, {  
        type: 'pie',  
        data: data,
        options: {
          responsive: true,
          legend: false,
        plugins: {
        title: {
          display: false,
        }
        }
    }
    }); 
  });

  //myBar.clear();
  //myBar.destroy();
}


function chartByCountry(data_count='', country_booking)
{
  const arr_sum_booking_country = [];
  const arr_booking_country_name = [];

  $.each(country_booking, function(i, v) {
    arr_booking_country_name.push(v.country_name);
    arr_sum_booking_country.push(v.total_booking);
  });

  const labels_bar = arr_booking_country_name;
  const data_bar = {
    labels: labels_bar,
    datasets: [{
      label: 'จำนวนการจอง',
      data: arr_sum_booking_country,
      fill: false,
      backgroundColor: '#fb4e42',
      borderColor: '#ff9689'
    }]
  };

  $(document).ready(function() {  
    var ctx1 = document.getElementById("chart_sum_booking_by_country");  
    window.myBar1 = new Chart(ctx1, {  
      type: 'line',
      data: data_bar,        
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: false,
          title: {
            display: false,
          }
        }
      },
    });
  });
}

function chartByCar(car_maintenance, start_date, end_date)
{
  $.ajax({
      type: 'post',
      url: baseUrl+'/chart-car-report/'+lang+'/'+id_branch,
      data: {'_token': csrf, search_start_date:start_date, search_end_date:end_date},
      dataType:'json',
      async: false,
      success: function(res){
        let data_count = '';
        let total_other_car = 0;
        let row_available_car = 1;
        let row_car_maintenance = 1;
        let html_available_car = '';
        let html_car_maintenance ='';
        let arr_car_total = [];
        let arr_car_color = [];
        
        total_other_car = res.data.total_car-(car_maintenance.sum+res.data.total_available_car+res.data.appointmentCar.send_car_today.sum+res.data.appointmentCar.return_car_today.sum);
        
        $('.text-sum-all-car').html(res.data.total_car);
        $('.text-all-car').html(total_other_car);
        $('.text-send-car-today').html(res.data.appointmentCar.send_car_today.sum);
        $('.text-return-car-today').html(res.data.appointmentCar.return_car_today.sum);
        $('.text-available-car').html(res.data.total_available_car);
        $('.text-car-maintenance').html(car_maintenance.sum); 
        $('.text-total-available-car').html(res.data.total_available_car);

        arr_car_total.push(car_maintenance.sum);
        arr_car_color.push(car_maintenance.color);
        arr_car_total.push(res.data.total_available_car);
        arr_car_color.push(res.data.color);
        arr_car_total.push(res.data.appointmentCar.send_car_today.sum);
        arr_car_color.push(res.data.appointmentCar.send_car_today.color);
        arr_car_total.push(res.data.appointmentCar.return_car_today.sum);
        arr_car_color.push(res.data.appointmentCar.return_car_today.color);
        arr_car_total.push(total_other_car);
        arr_car_color.push('#6755d5');

        $.each(res.data.data_car_free, function(i, data_car){
          var border_dashed_bottom_c5c5c5 = (row_available_car<res.data.total_available_car)?'border-dashed-bottom-c5c5c5':'';
          $.each(data_car, function(k, v){
            let total_car_model_available = 0;
            let arr_car_model_year = [];
            let last_year = Object.keys(v.car_model_year).sort().reverse()[0];
            let model_year = v.car_model_year[last_year];

            var show_cargeneration = (v.id_car_model==6)?' ('+Object.keys(v.car_model_year)[0]+'-'+model_year+')':'';

            html_available_car += '<li style="list-style: none;" class="py-2 '+border_dashed_bottom_c5c5c5+'"><i class="fa-solid fa-car mr-2"></i>'+v.car_model+show_cargeneration+'<span class="mx-2 text-orange">'+(v.total_car_model_year)+'</span> คัน<a href="'+baseUrl+'/timeline/'+lang+'/'+id_branch+'?search_by_car_model='+v.id_car_model+'" target="_blank" class="text-orange"><i class="fa-regular fa-eye ml-2"></i></a></li>';
          });
          row_available_car++;
        });

        start_date = month_short_thai(start_date);
        end_date = month_short_thai(end_date);

        $('.text-date-car').html(start_date+' - '+end_date);
        $('.available-car-list').html(html_available_car);

        $.each(car_maintenance.data_car, function(i, v){    
          var dt_pickup_date = month_short_thai(v.pickup_date);
          var dt_return_date = month_short_thai(v.return_date);
          var border_dashed_bottom_c5c5c5 = (row_car_maintenance<car_maintenance.sum)?'border-dashed-bottom-c5c5c5':'';

          html_car_maintenance += '<li style="list-style: none;" class="py-2 '+border_dashed_bottom_c5c5c5+'"><i class="fa-solid fa-screwdriver-wrench mr-2"></i>'+v.car_title+' '+v.car_model_title+' '+v.car_license+' ('+v.car_generation+') <span class="text-muted font-size-10">'+dt_pickup_date+' '+v.pickup_time+' - '+dt_return_date+' '+v.return_time+'</span></li>';

          row_car_maintenance++;
        });

        $('.text-maintenance-car-date').html(start_date+' - '+end_date);
        $('.text-total-car-maintenance').html(car_maintenance.sum);
        $('.maintenance-car-list').html(html_car_maintenance);

        const data3 = {
          labels: [],
          datasets: [
            {
                label: 'รายการรถยนต์',
                data: arr_car_total,
                backgroundColor: arr_car_color,
            }
          ]
        };

        $(document).ready(function() {  
          var ctx3 = document.getElementById("chart_car_status");  
          window.myBar3 = new Chart(ctx3, {  
              type: 'doughnut',  
              data: data3,
              options: {
                responsive: true,
                legend: false,
                  plugins: {
                  title: {
                    display: false,
                  }
                  }
              }
          }); 
        });

        let chartStatus = Chart.getChart("chart_car_status"); // <canvas> id
        if (chartStatus != undefined) {
          myBar3.clear();
          myBar3.destroy();
        }
      }
    });
}

function chartByPrice(data_count='', booking_date_price)
{
  var arr_date = [];
  var arr_booking_sum_amount = [];

  $.each(booking_date_price, function(i, v) {
    arr_date.push(i);
    arr_booking_sum_amount.push(v.total_price);
  });

  const labels_bar = arr_date;
  const data_bar = {
      labels: labels_bar,
      datasets: [{
        label: 'รายได้',
        data: arr_booking_sum_amount,
        fill: false,
        borderColor: '#ff4000',
      }]
  };

  $(document).ready(function() {  
      var ctx1 = document.getElementById("chart_sum_booking_by_price");  
      window.myBar1 = new Chart(ctx1, {  
        type: 'line',
        data: data_bar,
        options: {
          responsive: true,
          //aspectRatio: 4,
                maintainAspectRatio: false,
              plugins: {
                legend: false,
              title: {
                display: false,
              }
              }
        },
      }); 
  }); 
}

function chartByStatus(data_count='', booking_date_price, sum_booking_status)
{
  let arr_date = [];
  let arr_cancel_status = [];
  let arr_success_status = [];

  $.each(booking_date_price, function(i, v) {
    arr_date.push(i);
  });

  $.each(sum_booking_status, function(i_date, item_sum) {
    $.each(item_sum, function(k, v) {
      if(k==0)
        arr_cancel_status.push(v.sum);
      
      if(k==2)
        arr_success_status.push(v.sum);
    });
  });

  const labels_bar2 = arr_date;
  const data_bar2 = {
      labels: labels_bar2,
      datasets: [
        {
          label: 'ชำระเงิน',
          data: arr_success_status,
          fill: false,
          borderColor: '#5fac07',
        },
        {
          label: 'ยกเลิก',
          data: arr_cancel_status,
          fill: false,
          borderColor: '#ff4000',
        }
      ]
  };

    $(document).ready(function() {  
      var ctx2 = document.getElementById("chart_sum_booking_by_status");  
      window.myBarStatus = new Chart(ctx2, {  
        type: 'line',
        data: data_bar2,
        options: {
          responsive: true,
          //aspectRatio: 2,
          maintainAspectRatio: false,
          plugins: {
            legend: false,
            title: {
              display: false,
            }
          }
        },
      }); 
    });
}

function chartMaintenanceCarTransferMoney(data_count='')
{
  var arr_expense = [];
  var arr_expense_color = [];
  var arr_expense_label = [];

  $.ajax({
    type: 'post',
    url: baseUrl+'/chart-report/'+lang+'/'+id_branch,
    data: {'_token': csrf, chart_type:'maintenance_transfer_money', data_count:data_count},
    dataType:'json',
    async: false,
    success: function(res){
      $.each(res.data.data_expense, function(i, v) {
        arr_expense_label.push(v.label);
        arr_expense.push(v.total);
        arr_expense_color.push(v.color);
      });

      $('.total_maintenance_car_transfer_money').html(ReplaceNumberWithCommas(res.data.data_expense.transfer_money.total));
      $('.total_maintenance_car_expense').html(ReplaceNumberWithCommas(res.data.data_expense.car_expense.total));

      var total = res.data.data_expense.transfer_money.total-res.data.data_expense.car_expense.total;
      $('.total').html(ReplaceNumberWithCommas(total));
    }
  });
  
  const data = {
    labels: arr_expense_label,
    datasets: [
      {
          label: 'จำนวนเงิน',
          data: arr_expense,
          backgroundColor: arr_expense_color
      }
    ]
  };

  $(document).ready(function() {  
    var ctx = document.getElementById("chart_maintenance_car_transfer_money");  
    window.myBar = new Chart(ctx, {  
      type: 'doughnut',  
      data: data,
      options: {
        responsive: true,
        legend: false,
        plugins: {
          title: {
            display: false,
          }
        }
      }
    }); 
  });
}

function chartMaintenanceCarExpense(data_count='')
{
  var arr_month = ["ม.ค.","ก.พ.","มี.ค.","เม.ย.","พ.ค.","มิ.ย","ก.ค.","ส.ค.","ก.ย.","ต.ค.","พ.ย.","ธ.ค."];
  var arr_sum_amount = [];
  var arr_color = [];
  $.ajax({
    type: 'post',
    url: baseUrl+'/chart-report/'+lang+'/'+id_branch,
    data: {'_token': csrf, chart_type:'maintenance_expense', data_count:data_count},
    dataType:'json',
    async: false,
    success: function(res){
      $.each(res.data.sum_maintenance, function(i, v) {
        //arr_date.push(i);
        arr_sum_amount.push(v.sum);
        arr_color.push(v.color);
      });
    }
  });

  Chart.defaults.color = '#000';
  const labels_bar = arr_month;
  const data_bar = {
    labels: labels_bar,
    datasets: [{
      label: 'ค่าใช้จ่าย',
      data: arr_sum_amount,
      fill: false,
      backgroundColor: arr_color,
    }]
  };

  $(document).ready(function() {  
    var ctx1 = document.getElementById("chart_maintenance_car_expense");  
    window.myBar1 = new Chart(ctx1, {  
      type: 'bar',
      data: data_bar,        
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: false,
          title: {
            display: false,
          }
        }
      },
    }); 
  }); 
}

function chartByGender(data_count='', total_gender)
{
  var arr_month = ["ชาย","หญิง","บริษัท"];
  var arr_sum_amount = [];
  var arr_color = [];
  $.each(total_gender, function(i, v) {
    arr_sum_amount.push(v.sum_gender);
    arr_color.push(v.color);
  });

  Chart.defaults.color = '#000';
  const labels_bar = arr_month;
  const data_bar = {
    labels: labels_bar,
    datasets: [{
      label: 'สรุปจำนวนเพศที่ทำการจองทั้งหมด',
      data: arr_sum_amount,
      fill: false,
      backgroundColor: arr_color,
    }]
  };

  $(document).ready(function() {  
    var ctx1 = document.getElementById("chart_sum_gender");  
    window.myBar1 = new Chart(ctx1, {  
      type: 'bar',
      data: data_bar,        
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: false,
          title: {
            display: false,
          }
        }
      },
    }); 
  });
}
function chartSaleReport(data_count='', admin_booking, total_price_exclude_damage_insurance_price, total_booking)
{
  const arr_admin_name = [];
  const arr_sum_price = [];
  const arr_color = [];
  const arr_admin_total_booking = [];
  
  $.each(admin_booking, function(i, v) {
    arr_admin_name.push(v.admin_name);
    arr_sum_price.push((v.sum_price+v.admin_continue_total_price) - v.admin_damage_insurance_price);
    arr_color.push(v.color);
    arr_admin_total_booking.push(v.admin_total_booking);
  });
  
  $('.total_price').html(ReplaceNumberWithCommas(parseFloat(total_price_exclude_damage_insurance_price).toFixed(2)));
  $('.total_booking').html(total_booking);

  Chart.defaults.color = '#333';
  const labels_bar = arr_admin_name;
  const data_bar = {
    labels: labels_bar,
    datasets: [{
      label: 'รายได้',
      data: arr_sum_price,
      fill: false,
      backgroundColor: arr_color,
    }]
  };

  $(document).ready(function() {  
    var ctx1 = document.getElementById("chart_sale_report");  
    window.myBar1 = new Chart(ctx1, {  
      type: 'bar',
      data: data_bar,        
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: false,
          title: {
            display: false,
          }
        }
      },
    }); 
  });
}

function chartByLocation(data_count='', pickup_location, return_location)
{
  const arr_sum_pickup = [];
  const arr_pickup_location_name = [];
  const arr_sum_return = [];
  const arr_return_location_name = [];

  $.each(pickup_location, function(i, v) {
    arr_pickup_location_name.push(v.info.pickup_location);
    arr_sum_pickup.push(v.total_pickup_location);
  });

  $.each(return_location, function(i, v) {
    arr_return_location_name.push(v.info.return_location);
    arr_sum_return.push(v.total_return_location);
  });

  const labels_bar = arr_pickup_location_name;
  const data_bar = {
    labels: labels_bar,
    datasets: [{
      label: 'จำนวนการจองตามสถานที่ส่งรถ',
      data: arr_sum_pickup,
      fill: false,
      backgroundColor: '#fb4e42',
      borderColor: '#ff9689'
    }]
  };

  $(document).ready(function() {  
    var ctx1 = document.getElementById("chart_sum_pickup_location");  
    window.myBar1 = new Chart(ctx1, {  
      type: 'line',
      data: data_bar,        
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: false,
          title: {
            display: false,
          }
        }
      },
    });
  });

  const labels_bar2 = arr_return_location_name;
  const data_bar2 = {
    labels: labels_bar2,
    datasets: [{
      label: 'จำนวนการจองตามสถานที่คืนรถ',
      data: arr_sum_return,
      fill: false,
      backgroundColor: '#fb4e42',
      borderColor: '#ff9689'
    }]
  };

  $(document).ready(function() {  
    var ctx1 = document.getElementById("chart_sum_return_location");  
    window.myBar1 = new Chart(ctx1, {  
      type: 'line',
      data: data_bar2,        
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: false,
          title: {
            display: false,
          }
        }
      },
    });
  });
}
