import { BrowserRouter as Router, Routes, Route } from "react-router-dom";
import Navbar from "./components/Navbar";
import Footer from "./components/Footer";
import ScrollToTop from "./components/ScrollToTop";

import Home from "./pages/Home";
import NewsDetail from "./pages/homepage/NewsDetail";
import About from "./pages/About";
import FacilitiesPage from "./pages/FacilitiesPage";
import GalleryPage from "./pages/galleryPage";
import LocationPage from "./pages/lokasi/lokasiTempat";
import AlumniPage from "./pages/alumniPage";

const App = () => {
  return (
    <Router>
      <ScrollToTop />
      <div className="font-sans flex flex-col min-h-screen bg-gray-50">
        <Navbar />
        <main className="flex-grow pt-16 pb-10">
          <Routes>
            {/* Homepage */}
            <Route path="/" element={<Home />} />

            {/* News detail page */}
            <Route path="/news/:id" element={<NewsDetail />} />

            {/* Other pages */}
            <Route path="/about" element={<About />} />
            <Route path="/facilities" element={<FacilitiesPage />} />
            <Route path="/gallery" element={<GalleryPage />} />
            <Route path="/location" element={<LocationPage />} />
            <Route path="/alumni" element={<AlumniPage />} />

            {/* Optional: fallback route */}
            {/* <Route path="*" element={<NotFoundPage />} /> */}
          </Routes>
        </main>
        <Footer />
      </div>
    </Router>
  );
};

export default App;
