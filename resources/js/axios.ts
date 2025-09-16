import axios from "axios"
const axiosClient = axios.create({
    baseURL: window.location.origin,
  // baseURL: 'https://d301-2804-14c-121-2d81-d1ca-f2dc-838f-b4e8.ngrok-free.app',

})
axiosClient.defaults.withCredentials = true;
axiosClient.defaults.withXSRFToken = true;

export default axiosClient