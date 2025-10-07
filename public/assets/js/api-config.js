// api_config.js

// สร้าง Object กลางสำหรับเก็บการตั้งค่า API
const ApiConfig = {
    /**
     * ฟังก์ชันสำหรับสร้าง URL เพื่อดึงข้อมูลรุ่นรถ
     * @param {string} baseUrl - Base URL ของโปรเจกต์
     * @param {string} lang - รหัสภาษา
     * @param {string} id_branch - รหัสสาขา
     * @returns {string} - URL template ที่มี placeholder {id} สำหรับ id_brand
     */
    getCarModelsUrl: function(baseUrl, lang, id_branch) {
        return `${baseUrl}/luvdrive-api/car-model/${lang}?id_branch=${id_branch}&id_brand={id}`;
    },
    getCarLicensesUrl: function(baseUrl, lang, id_branch, id_car_model) {
        return `${baseUrl}/luvdrive-api/car-license/${lang}?id_branch=${id_branch}&id_car_model={id}`;
    }
};