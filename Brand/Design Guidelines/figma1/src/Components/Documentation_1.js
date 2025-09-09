import React from 'react'
import './Documentation_1.css'
import ImgAsset from '../public'
export default function Documentation_1 () {
	return (
		<div className='Documentation_1_Documentation'>
			<span className='Heading'>Relume Library Lite</span>
			<span className='Supportingtext'>We’re stoked you’re here! Here’s some important info to get started.</span>
			<span className='Supportingtext_1'>relume-library-lite.webflow.io</span>
			<img className='image4' src = {ImgAsset.Documentation_1_image4} />
			<div className='Frame243'>
				<div className='Frame235'>
					<img className='Vector29' src = {ImgAsset.Documentation_1_Vector29} />
					<div className='Frame234'>
						<span className='Heading_1'>About</span>
						<span className='Supportingtext_2'>Relume Library Lite is a simplified and free version of Relume Library to help you begin building Webflow sites in minutes as a beginner. We’ve collaborated with Webflow to create a collection of 50 components designed for beginners and accessible directly inside Webflow Designer.</span>
						<span className='Supportingtext_3'>What’s the difference between Relume Library Lite and Relume Library?</span>
						<span className='Supportingtext_4'>Relume Library Lite is built for those who are starting off in Webflow. It uses a simplified version of Finsweet’s Client-First Webflow class naming system, so you can learn best practices for your Webflow builds as you go.<br/>The full version of Relume Library is built for more advanced Webflow developers. It empowers you to build more scalable and organised Webflow sites at the cost of a steeper learning curve. If you're serious about Webflow, Relume Library is for you.‍<br/>Some other key differences include:<br/>Relume Library Lite is completely free.<br/>Relume Library Lite consists of 50 components, the full version of Relume Library has 850+ components.<br/>Relume Library Lite components can be accessed in Webflow's designer.<br/>The full version of Relume Library requires you to start each project using a starter project with all pre-built Client-First classes and an easy to update style guide.</span>
					</div>
				</div>
			</div>
		</div>
	)
}