import { useState, useEffect } from "react";
import AOS from "aos";
import "aos/dist/aos.css"; // Import AOS styles
import { section } from "framer-motion/client";

const SuccessAndFAQ = () => {
    useEffect(() => {
        AOS.init({
            duration: 1000, // Animation duration
            easing: "ease-in-out",
            once: true, // Animation will trigger only once
        });
    }, []);

    return (
       <section>

        <h1 className="text-black" data-aos="fade-up">
            Bergabunglah Dengan Kami dan Jadilah Bagian dari Keluarga Besar SMAN 2 PERCUT SEI TUAN!
        </h1>

       </section>
    );
};

export default SuccessAndFAQ;
