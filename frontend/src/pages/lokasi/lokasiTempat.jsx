import {
    FaMapMarkerAlt,
    FaPhone,
    FaEnvelope,
    FaBus,
    FaCar,
    FaSubway,
} from "react-icons/fa";

const LocationPage = () => {
    return (
        <div className="min-h-[calc(100vh-140px)] bg-gray-50">
            {/* Hero Section */}
            <div className="relative bg-blue-800 text-white py-20">
                <div className="container mx-auto px-4 text-center">
                    <h1 className="text-4xl md:text-5xl font-bold mb-4">
                        Lokasi Sekolah
                    </h1>
                    <p className="text-xl max-w-2xl mx-auto">
                        Temukan lokasi SMAN 2 PERCUT SEI TUAN dengan mudah
                    </p>
                </div>
            </div>

            {/* Main Content */}
            <div className="container mx-auto px-4 py-12">
                <div className="flex flex-col lg:flex-row gap-8">
                    {/* Map Section */}
                    <div className="lg:w-2/3">
                        <h2 className="text-2xl font-bold mb-6 flex items-center">
                            <FaMapMarkerAlt className="mr-2 text-red-500" />
                            Peta Lokasi
                        </h2>

                        {/* Interactive Map - Replace with your actual map embed */}
                        <div className="bg-white rounded-xl shadow-lg overflow-hidden h-96">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3981.857745432962!2d98.75883487473253!3d3.6199745963541208!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x303135e8aa55fecf%3A0x983bdda966e6b3fb!2sSma%20Negeri%202%20Percut%20Sei%20Tuan!5e0!3m2!1sid!2sid!4v1763743755907!5m2!1sid!2sid"
                                width="100%"
                                height="100%"
                                style={{ border: 0 }}
                                allowFullScreen=""
                                loading="lazy"
                                referrerPolicy="no-referrer-when-downgrade"
                                className="rounded-xl"
                            ></iframe>
                        </div>
                    </div>

                    {/* Contact Information */}
                    <div className="lg:w-1/3">
                        <div className="bg-white rounded-xl shadow-lg p-6 sticky top-4">
                            <h2 className="text-2xl font-bold mb-6">
                                Kontak & Alamat
                            </h2>

                            <div className="space-y-5">
                                <div className="flex items-start">
                                    <FaMapMarkerAlt className="text-red-500 text-xl mr-4 mt-1" />
                                    <div>
                                        <h3 className="font-semibold">
                                            Alamat Lengkap
                                        </h3>
                                        <p className="text-gray-600">
                                            Jl. Pendidikan, Bandar Klippa, Kec. Percut Sei Tuan, Kabupaten Deli Serdang, Sumatera Utara 20371
                                        </p>
                                    </div>
                                </div>

                                <div className="flex items-start">
                                    
                                </div>

                                <div className="flex items-start">
                                    <FaEnvelope className="text-green-500 text-xl mr-4 mt-1" />
                                    <div>
                                        <h3 className="font-semibold">Email</h3>
                                        <p className="text-gray-600">
                                            sman2percutseituan@gmail.com 
                                        </p>
                                    </div>
                                </div>

                                <div className="pt-4">
                                    <h3 className="font-semibold mb-2">
                                        Jam Operasional
                                    </h3>
                                    <ul className="space-y-2 text-gray-600">
                                        <li className="flex justify-between">
                                            <span>Senin-Sabtu (Kecuali Jumat):</span>
                                            <span>07.00 - 14.00 WIB</span>
                                        </li>
                                        <li className="flex justify-between">
                                            <span>Jumat:</span>
                                            <span>07.00 - 12.00 WIB</span>
                                        </li>
                                        <li className="flex justify-between">
                                            <span>Minggu:</span>
                                            <span>Tutup</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <button className="mt-8 w-full bg-blue-600 hover:bg-blue-700 text-white py-3 px-4 rounded-lg font-medium transition-colors">
                                Hubungi Kami
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    );
};

export default LocationPage;
