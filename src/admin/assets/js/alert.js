function confirmDelete(bookId) {
    Swal.fire({
        title: 'យូឯងប្រាកដអត់ហ្នឹងថាចង់លុបមីចេញ?', // "Are you sure?" in Khmer
        text: "គិតសិនទៅហី!", // "You won't be able to revert this!"
        width: 600,
        padding: '3em',
        color: '#FF69B4',
        background: '#fff url(https://sweetalert2.github.io/images/trees.png)',
        backdrop: `
            rgba(0,0,123,0.4)
            url("https://media0.giphy.com/media/v1.Y2lkPTc5MGI3NjExbDUwaHUyeTYwN290dGZ4aXJvdWhhbTVlcDkzMnpneTd3MzBxeXk1NCZlcD12MV9pbnRlcm5hbF9naWZfYnlfaWQmY3Q9Zw/901mxGLGQN2PyCQpoc/giphy.gif")
            left 30px top 30px 
            no-repeat
        `,
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'យល់ព្រម លុបវា!', // "Yes, delete it!"
        cancelButtonText: 'បោះបង់', // "Cancel"
    }).then((result) => {
        if (result.isConfirmed) {
            // Redirect to the PHP delete logic
            window.location.href = "manage_books.php?delete=" + bookId;
        }
    })
}