import { useParams, useNavigate } from "react-router-dom";
import { useEffect, useState } from "react";
import axios from "axios";

const NewsDetail = () => {
  const { id } = useParams();
  const navigate = useNavigate();
  const [news, setNews] = useState(null);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    axios
      .get(`http://localhost:8000/api/news/${id}`)
      .then((res) => {
        setNews(res.data);
        setLoading(false);
      })
      .catch(() => {
        setLoading(false);
        navigate("/"); // Jika error, kembali ke home
      });
  }, [id, navigate]);

  if (loading) return <p>Loading...</p>;
  if (!news) return <p>Berita tidak ditemukan.</p>;

  return (
    <div className="max-w-3xl mx-auto p-6">
      <button
        onClick={() => navigate(-1)}
        className="mb-4 text-blue-600 hover:underline"
      >
        ← Kembali
      </button>

      <h1 className="text-3xl font-bold mb-4">{news.title}</h1>
      <img
        src={`http://localhost:8000/storage/${news.photo.replace("public/", "")}`}
        alt={news.title}
        className="w-full h-64 object-cover rounded-lg mb-4"
      />
      <p className="text-sm text-gray-500 mb-2">
        {new Date(news.date).toLocaleDateString("id-ID", {
          day: "numeric",
          month: "long",
          year: "numeric",
        })}
      </p>
      <p className="whitespace-pre-line text-gray-700">{news.description}</p>

      {news.file && news.file.trim() !== "" && (
        <a
          href={`http://localhost:8000/storage/${news.file.replace("public/", "")}`}
          download
          className="mt-4 inline-block text-blue-600 hover:text-blue-800 underline"
        >
          📄 Unduh File: {news.file.split("/").pop()}
        </a>
      )}
    </div>
  );
};

export default NewsDetail;
