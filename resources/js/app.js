// Livewire 3 ships its own Alpine (with the focus and intersect plugins), so
// use that copy rather than loading a second one.
import {
    Livewire,
    Alpine,
} from "../../vendor/livewire/livewire/dist/livewire.esm";
import Swiper from "swiper";
import { Mousewheel } from "swiper/modules";

import "swiper/css";

import { createApp } from "vue";
const app = createApp();

// import teamMap from "./components/teammap.vue";
// app.component("team-map", teamMap);
// app.mount("#app");

window.Swiper = Swiper;
window.SwiperMousewheel = Mousewheel;
window.Alpine = Alpine;
Livewire.start();
